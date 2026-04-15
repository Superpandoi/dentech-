<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayMongoService
{
    private string $apiKey;
    private string $baseUrl;
    private string $publicKey;

    public function __construct()
    {
        $this->publicKey = (string) config('services.paymongo.public_key', '');
        $this->apiKey = (string) config('services.paymongo.secret_key', '');
        $this->baseUrl = 'https://api.paymongo.com/v1';
    }

    /**
     * Create a PayMongo payment source
     */
    public function createPaymentSource(Payment $payment, string $redirectUrl): array|null
    {
        if (!$this->hasCredentials()) {
            Log::warning('PayMongo createPaymentSource skipped because credentials are missing', [
                'payment_id' => $payment->id,
            ]);

            return null;
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post("{$this->baseUrl}/sources", [
                    'data' => [
                        'attributes' => [
                            'amount' => (int)($payment->amount * 100), // in cents
                            'currency' => 'PHP',
                            'type' => 'gcash',
                            'redirect' => [
                                'success' => $redirectUrl . '?status=success',
                                'failed' => $redirectUrl . '?status=failed',
                            ],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PayMongo CreateSource Error', [
                'payment_id' => $payment->id,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayMongo CreateSource Exception', [
                'payment_id' => $payment->id,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Get payment source details
     */
    public function getPaymentSource(string $sourceId): array|null
    {
        if (!$this->hasCredentials()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->get("{$this->baseUrl}/sources/{$sourceId}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('PayMongo GetSource Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Create a payment from a source
     */
    public function createPayment(string $sourceId, int $amountInCents, string $description = ''): array|null
    {
        if (!$this->hasCredentials()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post("{$this->baseUrl}/payments", [
                    'data' => [
                        'attributes' => [
                            'amount' => $amountInCents,
                            'currency' => 'PHP',
                            'source' => [
                                'id' => $sourceId,
                                'type' => 'source',
                            ],
                            'description' => $description,
                        ],
                    ],
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PayMongo CreatePayment Error', [
                'source_id' => $sourceId,
                'status' => $response->status(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayMongo CreatePayment Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get payment details
     */
    public function getPayment(string $paymentId): array|null
    {
        if (!$this->hasCredentials()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->get("{$this->baseUrl}/payments/{$paymentId}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('PayMongo GetPayment Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        if (!$this->hasCredentials()) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $this->apiKey);
        return hash_equals($expectedSignature, $signature);
    }

    public function hasCredentials(): bool
    {
        return $this->publicKey !== '' && $this->apiKey !== '';
    }
}
