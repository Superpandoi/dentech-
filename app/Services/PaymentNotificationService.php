<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentNotificationService
{
    public function sendPaymentReceipt(Payment $payment): bool
    {
        $payment->loadMissing('appointment.user');

        $appointment = $payment->appointment;
        $recipient = $appointment?->guest_email ?: ($appointment?->user?->email);

        if (!$appointment || !$recipient) {
            return false;
        }

        if (!$this->hasConfiguredSmtpCredentials()) {
            Log::warning('Payment receipt email skipped because SMTP credentials are missing', [
                'payment_id' => $payment->id,
                'recipient' => $recipient,
            ]);

            return false;
        }

        $scheduledAt = $appointment->scheduled_at->format('M d, Y h:i A');
        $receiptNumber = 'RCPT-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT);
        $paidAt = $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : now()->format('M d, Y h:i A');

        $html = "
            <div style='font-family:Arial,sans-serif;color:#123f3c;line-height:1.5;max-width:600px;margin:0 auto;'>
                <div style='background:#ecfdf5;border-left:4px solid #10b981;padding:15px;margin-bottom:20px;border-radius:4px;'>
                    <strong style='color:#059669;'>Payment Received</strong>
                </div>

                <h2 style='color:#123f3c;margin-bottom:10px;'>Payment Receipt</h2>

                <div style='background:#f9fafb;padding:15px;border-radius:6px;margin-bottom:20px;'>
                    <p><strong>Receipt Number:</strong> {$receiptNumber}</p>
                    <p><strong>Amount Paid:</strong> PHP " . number_format((float) $payment->amount, 2) . "</p>
                    <p><strong>Payment Method:</strong> " . ucfirst((string) $payment->payment_method) . "</p>
                    <p><strong>Date Paid:</strong> {$paidAt}</p>
                </div>

                <h3 style='color:#123f3c;margin-bottom:10px;'>Appointment Details</h3>
                <div style='background:#f9fafb;padding:15px;border-radius:6px;margin-bottom:20px;'>
                    <p><strong>Treatment:</strong> {$appointment->treatment}</p>
                    <p><strong>Scheduled Date and Time:</strong> {$scheduledAt}</p>
                    <p><strong>Reference Code:</strong> {$appointment->reference_code}</p>
                </div>

                <p style='color:#6b7280;font-size:14px;'>
                    We appreciate your payment. Please arrive 10 minutes early on your appointment day.
                    If you have any questions, please contact us at support@dentech.com.
                </p>
            </div>
        ";

        try {
            Mail::html($html, function ($mail) use ($recipient, $receiptNumber) {
                $fromAddress = config('mail.from.address') ?: 'no-reply@dentech.test';
                $fromName = config('mail.from.name') ?: 'Dentech';

                $mail->from($fromAddress, $fromName);
                $mail->to($recipient)->subject("Dentech Payment Receipt - {$receiptNumber}");
            });

            return true;
        } catch (\Throwable $e) {
            Log::error('Payment receipt email failed', [
                'payment_id' => $payment->id,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function hasConfiguredSmtpCredentials(): bool
    {
        return filled(config('mail.mailers.smtp.username')) && filled(config('mail.mailers.smtp.password'));
    }
}
