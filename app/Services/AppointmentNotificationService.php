<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentNotificationService
{
    public function sendBookingSubmitted(Appointment $appointment): bool
    {
        $recipient = $this->resolveRecipientEmail($appointment);
        if (!$recipient) {
            return false;
        }

        $subject = 'Dentech Booking Received: ' . $appointment->reference_code;
        return $this->sendEmail($appointment, $recipient, $subject, 'Pending Review', 'Your booking was received and is waiting for clinic approval.');
    }

    public function sendStatusUpdate(Appointment $appointment, string $statusText, string $message): bool
    {
        $recipient = $this->resolveRecipientEmail($appointment);
        if (!$recipient) {
            return false;
        }

        $subject = 'Dentech Booking Update: ' . $appointment->reference_code . ' (' . $statusText . ')';
        return $this->sendEmail($appointment, $recipient, $subject, $statusText, $message);
    }

    private function sendEmail(Appointment $appointment, string $recipient, string $subject, string $statusText, string $message): bool
    {
        if (!$this->hasConfiguredSmtpCredentials()) {
            Log::warning('Appointment notification skipped because SMTP credentials are missing', [
                'reference_code' => $appointment->reference_code,
                'recipient' => $recipient,
            ]);

            return false;
        }

        $scheduledAt = \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A');
        $ticketUrl = url('/appointments/ticket/' . rawurlencode($appointment->reference_code)) . '?email=' . urlencode($recipient);
        $trackUrl = url('/appointments/track') . '?reference_code=' . urlencode($appointment->reference_code) . '&email=' . urlencode($recipient);
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($ticketUrl);

        $html = "
            <div style='font-family:Arial,sans-serif;color:#123f3c;line-height:1.5;'>
                <h2 style='margin:0 0 12px;'>Dentech Appointment Update</h2>
                <p style='margin:0 0 10px;'>{$message}</p>
                <p style='margin:0 0 6px;'><strong>Status:</strong> {$statusText}</p>
                <p style='margin:0 0 6px;'><strong>Reference:</strong> {$appointment->reference_code}</p>
                <p style='margin:0 0 6px;'><strong>Treatment:</strong> {$appointment->treatment}</p>
                <p style='margin:0 0 16px;'><strong>Schedule:</strong> {$scheduledAt}</p>
                <p style='margin:0 0 8px;'><a href='{$ticketUrl}' style='color:#1f6f69;'>Open your appointment ticket PDF</a></p>
                <p style='margin:0 0 8px;'><a href='{$ticketUrl}&download=1' style='color:#1f6f69;'>Download appointment ticket PDF</a></p>
                <p style='margin:0 0 8px;'><a href='{$trackUrl}' style='color:#1f6f69;'>Track this appointment online</a></p>
                <p style='margin:0 0 8px;'>Scan this QR code to open your appointment ticket PDF:</p>
                <img src='{$qrUrl}' alt='Appointment Tracking QR' width='180' height='180' style='border:1px solid #dceee8;border-radius:8px;'>
            </div>
        ";

        try {
            Mail::html($html, function ($mail) use ($recipient, $subject) {
                $fromAddress = config('mail.from.address') ?: 'no-reply@dentech.test';
                $fromName = config('mail.from.name') ?: 'Dentech';
                $mail->from($fromAddress, $fromName);
                $mail->to($recipient)->subject($subject);
            });
            return true;
        } catch (\Throwable $e) {
            Log::warning('Appointment notification failed', [
                'reference_code' => $appointment->reference_code,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    private function resolveRecipientEmail(Appointment $appointment): ?string
    {
        if ($appointment->guest_email) {
            return $appointment->guest_email;
        }

        if ($appointment->relationLoaded('user') && $appointment->user && $appointment->user->email) {
            return $appointment->user->email;
        }

        return $appointment->user ? $appointment->user->email : null;
    }

    private function hasConfiguredSmtpCredentials(): bool
    {
        return filled(config('mail.mailers.smtp.username')) && filled(config('mail.mailers.smtp.password'));
    }
}
