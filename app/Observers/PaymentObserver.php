<?php

namespace App\Observers;

use App\Models\Payment;
use App\Services\PaymentNotificationService;

class PaymentObserver
{
    public function updated(Payment $payment): void
    {
        if (!$payment->wasChanged('status')) {
            return;
        }

        if ($payment->status !== 'paid') {
            return;
        }

        app(PaymentNotificationService::class)->sendPaymentReceipt($payment);
    }
}
