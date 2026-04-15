<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Services\PayMongoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private PayMongoService $payMongo;

    public function __construct(PayMongoService $payMongo)
    {
        $this->payMongo = $payMongo;
    }

    /**
     * Show payment page for appointment
     */
    public function show(Appointment $appointment)
    {
        if (!$this->canAccessAppointment($appointment)) {
            return redirect('/appointments')->with('error', 'You do not have permission to view this payment page.');
        }

        // Check if appointment is confirmed and not yet paid
        if ($appointment->status !== 'confirmed') {
            return redirect('/appointments')->with('error', 'Appointment must be confirmed before payment.');
        }

        if ($appointment->payment_status === 'paid') {
            return redirect('/appointments')->with('info', 'This appointment is already paid.');
        }

        $payment = $appointment->payment;
        $paymongoAvailable = $this->payMongo->hasCredentials();

        return view('payments.show', [
            'appointment' => $appointment,
            'payment' => $payment,
            'paymongoAvailable' => $paymongoAvailable,
        ]);
    }

    /**
     * Store payment record (mark as COD or initiate PayMongo)
     */
    public function store(Request $request, Appointment $appointment)
    {
        if (!$this->canAccessAppointment($appointment)) {
            return redirect('/appointments')->with('error', 'You do not have permission to start payment for this appointment.');
        }

        if ($appointment->status !== 'confirmed') {
            return redirect('/appointments/' . $appointment->id)->with('error', 'Only confirmed appointments can proceed to payment.');
        }

        if ($appointment->payment_status === 'paid') {
            return redirect('/appointments/' . $appointment->id)->with('info', 'This appointment is already paid.');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:paymongo,cod',
        ]);

        // Check if payment already exists
        $payment = $appointment->payment;

        if (!$payment) {
            $payment = Payment::create([
                'appointment_id' => $appointment->id,
                'user_id' => $appointment->user_id,
                'treatment_name' => $appointment->treatment,
                'amount' => $appointment->price,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
            ]);
        } elseif ($payment->status !== 'paid') {
            $payment->payment_method = $validated['payment_method'];
            $payment->status = 'pending';
            $payment->failure_reason = null;
            $payment->save();
        }

        if ($validated['payment_method'] === 'cod') {
            // COD: Just mark as pending, patient will pay at clinic
            return redirect("/payments/{$payment->id}/cod-confirmation")
                ->with('success', 'COD selected. You will pay at the clinic on appointment day.');
        }

        // PayMongo: Redirect to payment gateway
        return $this->initiatePayMongoPayment($payment);
    }

    /**
     * Initiate PayMongo payment
     */
    private function initiatePayMongoPayment(Payment $payment)
    {
        $redirectUrl = route('payments.paymongo-callback', ['payment' => $payment->id]);
        $sourceData = $this->payMongo->createPaymentSource($payment, $redirectUrl);

        if (!$sourceData) {
            return back()->with('error', 'Failed to initiate payment. Please try again.');
        }

        $sourceId = $sourceData['data']['id'] ?? null;
        $checkoutUrl = $sourceData['data']['attributes']['redirect']['checkout_url'] ?? null;

        if (!$sourceId || !$checkoutUrl) {
            Log::error('PayMongo source missing required fields', ['data' => $sourceData]);
            return back()->with('error', 'Payment initialization failed. Please try again.');
        }

        // Store source ID for later verification
        $payment->update(['transaction_id' => $sourceId]);

        return redirect($checkoutUrl);
    }

    /**
     * Handle PayMongo callback
     */
    public function paymongoCallback(Request $request, Payment $payment)
    {
        $status = $request->query('status');

        if ($status === 'success') {
            // Verify the payment with PayMongo
            $sourceData = $this->payMongo->getPaymentSource($payment->transaction_id);

            if ($sourceData && ($sourceData['data']['attributes']['status'] ?? null) === 'chargeable') {
                // Create payment on PayMongo
                $amountInCents = (int)($payment->amount * 100);
                $paymentData = $this->payMongo->createPayment(
                    $payment->transaction_id,
                    $amountInCents,
                    "Appointment Payment - {$payment->appointment->reference_code}"
                );

                if ($paymentData && ($paymentData['data']['attributes']['status'] ?? null) === 'succeeded') {
                    // Mark as paid
                    DB::transaction(function () use ($payment, $paymentData) {
                        $payment->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]);

                        $payment->appointment->update([
                            'payment_status' => 'paid',
                            'paid_at' => now(),
                            'payment_method' => 'paymongo',
                        ]);
                    });

                    return redirect("/appointments/{$payment->appointment->id}")
                        ->with('success', 'Payment successful! Your appointment is confirmed.');
                }
            }
        }

        // Payment failed
        $payment->update(['status' => 'failed']);

        return redirect("/payments/{$payment->appointment->id}")
            ->with('error', 'Payment failed. Please try again or use Cash on Delivery.');
    }

    /**
     * Show COD confirmation page
     */
    public function codConfirmation(Payment $payment)
    {
        return view('payments.cod-confirmation', ['payment' => $payment]);
    }

    /**
     * Confirm COD payment (Admin)
     */
    public function confirmCod(Request $request, Payment $payment)
    {
        if (session('role') !== 'admin') {
            abort(403);
        }

        if ($payment->status === 'paid') {
            $redirectPath = session('role') === 'admin'
                ? "/admin/appointments/{$payment->appointment->id}"
                : "/appointments/{$payment->appointment->id}";

            return redirect($redirectPath)
                ->with('info', 'This payment is already marked as received.');
        }

        $validated = $request->validate([
            'payment_date' => 'required|date|before_or_equal:today',
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status' => 'paid',
                'paid_at' => $validated['payment_date'],
            ]);

            $payment->appointment->update([
                'payment_status' => 'paid',
                'paid_at' => $validated['payment_date'],
                'payment_method' => 'cod',
            ]);
        });

        $redirectPath = session('role') === 'admin'
            ? "/admin/appointments/{$payment->appointment->id}"
            : "/appointments/{$payment->appointment->id}";

        return redirect($redirectPath)
            ->with('success', 'Payment confirmed as COD.');
    }

    private function canAccessAppointment(Appointment $appointment): bool
    {
        if (session('role') === 'admin') {
            return true;
        }

        $currentUserId = session('user_id');

        if (!$currentUserId) {
            return false;
        }

        return (int) $appointment->user_id === (int) $currentUserId;
    }
}
