<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Models\Treatment;
use App\Services\AppointmentNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct(private AppointmentNotificationService $notificationService)
    {
    }

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = User::where('email', $data['email'])->where('role', 'admin')->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return back()->with('error', 'Invalid admin credentials.');
        }

        session(['user_id' => $admin->id, 'role' => 'admin']);
        return redirect('/admin/dashboard')->with('success', 'Welcome to Dentech Admin Console.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'role']);
        $request->session()->flush();

        return redirect('/')->with('success', 'Admin logged out.');
    }

    public function dashboard(Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        // Analytics
        $totalToday = Appointment::whereDate('scheduled_at', today())->count();
        $pendingCount = Appointment::where('status', 'pending')->count();
        $popularService = Appointment::selectRaw('treatment, COUNT(*) as count')
            ->groupBy('treatment')
            ->orderBy('count', 'desc')
            ->first();

        // Filter appointments
        $status = $request->get('status', 'pending');
        $paymentFilter = $request->get('payment_filter', 'all');
        $dateFilter = $request->get('date_filter', 'all_time');
        $treatment = $request->get('treatment', 'all');
        $specificDate = $request->get('specific_date', '');
        $search = trim($request->get('search', ''));

        $unpaidConfirmedCount = Appointment::where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereDoesntHave('payment')
                    ->orWhereHas('payment', function ($q2) {
                        $q2->where('status', '!=', 'paid');
                    });
            })
            ->count();

        $tabCounts = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
            'reschedule_required' => Appointment::where('status', 'reschedule_required')->count(),
            'all' => Appointment::count(),
            'today' => Appointment::whereDate('scheduled_at', today())->count(),
            'need_payment' => $unpaidConfirmedCount,
        ];

        $query = Appointment::with(['user', 'payment']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_code', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($paymentFilter === 'unpaid') {
            $query->where('status', 'confirmed')
                ->where(function ($q) {
                    $q->whereDoesntHave('payment')
                        ->orWhereHas('payment', function ($q2) {
                            $q2->where('status', '!=', 'paid');
                        });
                });
        } elseif ($paymentFilter === 'paid') {
            $query->whereHas('payment', function ($q) {
                $q->where('status', 'paid');
            });
        }

        // Date filtering logic
        if ($dateFilter === 'today') {
            $query->whereDate('scheduled_at', today());
        } elseif ($dateFilter === 'this_week') {
            $query->whereBetween('scheduled_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        } elseif ($dateFilter === 'all_time') {
            // No date filter
        } elseif ($dateFilter === 'specific' && $specificDate) {
            $query->whereDate('scheduled_at', $specificDate);
        }

        if ($treatment !== 'all') {
            $query->where('treatment', $treatment);
        }

        // Show latest activity first so admins see newest status changes at the top.
        $appointments = $query->orderByDesc('updated_at')->orderByDesc('id')->get();

        $latestStatusUpdates = Appointment::with('user')
            ->whereIn('status', ['confirmed', 'cancelled', 'reschedule_required'])
            ->orderByDesc('updated_at')
            ->limit(8)
            ->get();

        $unpaidConfirmedAppointments = Appointment::with(['user', 'payment'])
            ->where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereDoesntHave('payment')
                    ->orWhereHas('payment', function ($q2) {
                        $q2->where('status', '!=', 'paid');
                    });
            })
            ->orderBy('scheduled_at')
            ->limit(8)
            ->get();

        // Get all treatments for filter dropdown
        $treatments = Treatment::all();

        return view('admin.dashboard', compact('appointments', 'totalToday', 'pendingCount', 'popularService', 'status', 'paymentFilter', 'dateFilter', 'treatment', 'specificDate', 'search', 'treatments', 'tabCounts', 'latestStatusUpdates', 'unpaidConfirmedCount', 'unpaidConfirmedAppointments'));
    }

    public function exportAppointmentsCsv(Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $status = $request->get('status', 'pending');
        $paymentFilter = $request->get('payment_filter', 'all');
        $dateFilter = $request->get('date_filter', 'all_time');
        $treatment = $request->get('treatment', 'all');
        $specificDate = $request->get('specific_date', '');
        $search = trim($request->get('search', ''));

        $query = Appointment::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_code', 'like', "%{$search}%")
                    ->orWhere('guest_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($paymentFilter === 'unpaid') {
            $query->where('status', 'confirmed')
                ->where(function ($q) {
                    $q->whereDoesntHave('payment')
                        ->orWhereHas('payment', function ($q2) {
                            $q2->where('status', '!=', 'paid');
                        });
                });
        } elseif ($paymentFilter === 'paid') {
            $query->whereHas('payment', function ($q) {
                $q->where('status', 'paid');
            });
        }

        if ($dateFilter === 'today') {
            $query->whereDate('scheduled_at', today());
        } elseif ($dateFilter === 'this_week') {
            $query->whereBetween('scheduled_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]);
        } elseif ($dateFilter === 'specific' && $specificDate) {
            $query->whereDate('scheduled_at', $specificDate);
        }

        if ($treatment !== 'all') {
            $query->where('treatment', $treatment);
        }

        $appointments = $query->orderBy('scheduled_at')->get();

        $fileName = 'appointments-export-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($appointments) {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Reference Code',
                'Treatment',
                'Patient Name',
                'Patient Email',
                'Scheduled At',
                'Status',
                'Price',
                'Notes',
            ]);

            foreach ($appointments as $appointment) {
                $patientName = $appointment->user ? $appointment->user->name : $appointment->guest_name;
                $patientEmail = $appointment->guest_email ?: ($appointment->user ? $appointment->user->email : '');

                fputcsv($output, [
                    $appointment->reference_code,
                    $appointment->treatment,
                    $patientName,
                    $patientEmail,
                    \Carbon\Carbon::parse($appointment->scheduled_at)->format('Y-m-d H:i:s'),
                    $appointment->status,
                    number_format((float) $appointment->price, 2, '.', ''),
                    $appointment->notes,
                ]);
            }

            fclose($output);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function showAppointment($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $appointment = Appointment::with(['user', 'payment'])->findOrFail($id);

        return view('admin.appointment-detail', compact('appointment'));
    }

    public function confirm($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'pending') {
            return redirect('/admin/dashboard')->with('error', 'Only pending appointments can be approved.');
        }

        $bufferMinutes = 15;
        $notificationFailed = false;

        // Approve winner
        $appointment->status = 'confirmed';
        $appointment->save();
        $appointment->load('user');
        if (!$this->notificationService->sendStatusUpdate(
            $appointment,
            'Confirmed',
            'Good news. Your appointment has been approved by the clinic staff. Please proceed to the clinic on your scheduled date and time and present your reference code at check-in.'
        )) {
            $notificationFailed = true;
        }

        // Build confirmed window using treatment duration + buffer
        $confirmedTreatment = Treatment::where('name', $appointment->treatment)->first();
        $confirmedDuration = $confirmedTreatment ? $confirmedTreatment->duration : 30;
        $confirmedStart = \Carbon\Carbon::parse($appointment->scheduled_at);
        $confirmedEnd = $confirmedStart->copy()->addMinutes($confirmedDuration + $bufferMinutes);

        // Auto-update other pending requests that conflict with this confirmed window
        $pendingToReschedule = Appointment::where('status', 'pending')
            ->where('id', '!=', $appointment->id)
            ->whereDate('scheduled_at', $confirmedStart->toDateString())
            ->get();

        foreach ($pendingToReschedule as $pending) {
            $pendingTreatment = Treatment::where('name', $pending->treatment)->first();
            $pendingDuration = $pendingTreatment ? $pendingTreatment->duration : 30;
            $pendingStart = \Carbon\Carbon::parse($pending->scheduled_at);
            $pendingEnd = $pendingStart->copy()->addMinutes($pendingDuration + $bufferMinutes);

            if ($pendingStart < $confirmedEnd && $pendingEnd > $confirmedStart) {
                $pending->status = 'reschedule_required';
                $pending->save();
                $pending->load('user');
                if (!$this->notificationService->sendStatusUpdate(
                    $pending,
                    'Reschedule Required',
                    'Your requested slot is no longer available. Please choose a new schedule.'
                )) {
                    $notificationFailed = true;
                }
            }
        }

        $selectedPaymentMethod = $appointment->payment_method ?: 'cod';

        $payment = Payment::firstOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'user_id' => $appointment->user_id,
                'treatment_name' => $appointment->treatment,
                'amount' => $appointment->price,
                'payment_method' => $selectedPaymentMethod,
                'status' => 'pending',
            ]
        );

        if ($payment->status !== 'paid' && $payment->payment_method !== $selectedPaymentMethod) {
            $payment->payment_method = $selectedPaymentMethod;
            $payment->save();
        }

        if ($payment->status !== 'paid') {
            $appointment->payment_status = 'unpaid';
            $appointment->paid_at = null;
            $appointment->payment_method = $selectedPaymentMethod;
            $appointment->save();
        }

        $redirect = redirect("/admin/appointments/{$appointment->id}")
            ->with('success', 'Appointment confirmed: ' . $appointment->reference_code . '. Selected payment method: ' . strtoupper($selectedPaymentMethod) . '.');

        if ($notificationFailed) {
            $redirect->with('warning', 'The appointment status was updated, but email delivery failed. Check Gmail SMTP username/password in .env.');
        }

        return $redirect;
    }

    public function cancel($id, Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $appointment = Appointment::findOrFail($id);
        $notificationFailed = false;
        $appointment->status = 'cancelled';
        $appointment->save();
        $appointment->load('user');
        if (!$this->notificationService->sendStatusUpdate(
            $appointment,
            'Cancelled',
            'Your appointment was cancelled by clinic staff. Please contact the clinic or rebook as needed.'
        )) {
            $notificationFailed = true;
        }

        $redirect = redirect('/admin/dashboard')->with('success', 'Appointment cancelled: ' . $appointment->reference_code);

        if ($notificationFailed) {
            $redirect->with('warning', 'The cancellation was saved, but email delivery failed. Check Gmail SMTP username/password in .env.');
        }

        return $redirect;
    }

    public function reschedule($id, Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $appointment = Appointment::findOrFail($id);

        $data = $request->validate([
            'scheduled_date' => 'required|date',
            'scheduled_time' => ['required', 'date_format:H:i'],
            'notes' => 'nullable|string|max:1000',
        ]);

        $scheduledAt = $data['scheduled_date'] . ' ' . $data['scheduled_time'];
        if (\Carbon\Carbon::parse($scheduledAt)->isPast()) {
            return back()->with('error', 'Cannot reschedule to a past date/time.')->withInput();
        }

        $bufferMinutes = 15;
        $requestStart = \Carbon\Carbon::parse($scheduledAt);
        $requestTreatment = Treatment::where('name', $appointment->treatment)->first();
        $requestDuration = $requestTreatment ? $requestTreatment->duration : 30;
        $requestEnd = $requestStart->copy()->addMinutes($requestDuration + $bufferMinutes);

        $confirmedCandidates = Appointment::where('status', 'confirmed')
            ->where('id', '!=', $id)
            ->whereDate('scheduled_at', $requestStart->toDateString())
            ->get();

        foreach ($confirmedCandidates as $candidate) {
            $candidateTreatment = Treatment::where('name', $candidate->treatment)->first();
            $candidateDuration = $candidateTreatment ? $candidateTreatment->duration : 30;
            $candidateStart = \Carbon\Carbon::parse($candidate->scheduled_at);
            $candidateEnd = $candidateStart->copy()->addMinutes($candidateDuration + $bufferMinutes);

            if ($requestStart < $candidateEnd && $requestEnd > $candidateStart) {
                return back()->with('error', 'This time slot is not available due to an existing confirmed appointment. Pending bookings may still be allowed; please choose another time or handle pending requests via dashboard.');
            }
        }

        $appointment->scheduled_at = $scheduledAt;
        $appointment->notes = $data['notes'] ?? $appointment->notes;

        // If rescheduling a "reschedule_required" appointment, set it to confirmed since it's now at an available time
        if ($appointment->status === 'reschedule_required') {
            $appointment->status = 'confirmed';
        }

        $appointment->save();
        $appointment->load('user');

        $statusText = $appointment->status === 'confirmed' ? 'Rescheduled and Confirmed' : 'Rescheduled';
        $notificationFailed = false;
        if (!$this->notificationService->sendStatusUpdate(
            $appointment,
            $statusText,
            'Your appointment schedule has been updated by the clinic. Please review your new date/time.'
        )) {
            $notificationFailed = true;
        }

        // If the rescheduled appointment is now confirmed, check for conflicting pending appointments
        if ($appointment->status === 'confirmed') {
            // Build confirmed window using treatment duration + buffer
            $confirmedTreatment = Treatment::where('name', $appointment->treatment)->first();
            $confirmedDuration = $confirmedTreatment ? $confirmedTreatment->duration : 30;
            $confirmedStart = \Carbon\Carbon::parse($appointment->scheduled_at);
            $confirmedEnd = $confirmedStart->copy()->addMinutes($confirmedDuration + $bufferMinutes);

            // Auto-update other pending requests that conflict with this rescheduled confirmed window
            $pendingToReschedule = Appointment::where('status', 'pending')
                ->where('id', '!=', $appointment->id)
                ->whereDate('scheduled_at', $confirmedStart->toDateString())
                ->get();

            foreach ($pendingToReschedule as $pending) {
                $pendingTreatment = Treatment::where('name', $pending->treatment)->first();
                $pendingDuration = $pendingTreatment ? $pendingTreatment->duration : 30;
                $pendingStart = \Carbon\Carbon::parse($pending->scheduled_at);
                $pendingEnd = $pendingStart->copy()->addMinutes($pendingDuration + $bufferMinutes);

                if ($pendingStart < $confirmedEnd && $pendingEnd > $confirmedStart) {
                    $pending->status = 'reschedule_required';
                    $pending->save();
                    $pending->load('user');
                    if (!$this->notificationService->sendStatusUpdate(
                        $pending,
                        'Reschedule Required',
                        'Your requested slot overlaps with a confirmed booking. Please choose another time.'
                    )) {
                        $notificationFailed = true;
                    }
                }
            }
        }

        $redirect = redirect('/admin/dashboard')->with('success', 'Appointment rescheduled: ' . $appointment->reference_code);

        if ($notificationFailed) {
            $redirect->with('warning', 'The reschedule was saved, but at least one email delivery failed. Check Gmail SMTP username/password in .env.');
        }

        return $redirect;
    }

    public function destroy($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $appointment = Appointment::findOrFail($id);

        if (!in_array($appointment->status, ['confirmed', 'cancelled'])) {
            return redirect('/admin/dashboard')->with('error', 'Only confirmed or cancelled appointments can be deleted.');
        }

        $reference = $appointment->reference_code;
        $appointment->delete();

        return redirect('/admin/dashboard')->with('success', 'Appointment deleted: ' . $reference);
    }

    public function reviews(Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $visibility = $request->query('visibility', 'all');

        $query = Review::query()->orderByDesc('created_at');

        if ($visibility === 'visible') {
            $query->where('is_visible', true);
        } elseif ($visibility === 'hidden') {
            $query->where('is_visible', false);
        }

        $reviews = $query->paginate(12)->withQueryString();

        $counts = [
            'all' => Review::count(),
            'visible' => Review::where('is_visible', true)->count(),
            'hidden' => Review::where('is_visible', false)->count(),
        ];

        return view('admin.reviews', compact('reviews', 'visibility', 'counts'));
    }

    public function toggleReviewVisibility($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $review = Review::findOrFail($id);
        $review->is_visible = !$review->is_visible;
        $review->save();

        $message = $review->is_visible ? 'Review is now visible on the landing page.' : 'Review was hidden from the landing page.';

        return back()->with('success', $message);
    }

    public function destroyReview($id)
    {
        if (session('role') !== 'admin') {
            return redirect('/admin/login')->with('error', 'Please login as admin.');
        }

        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }

}
