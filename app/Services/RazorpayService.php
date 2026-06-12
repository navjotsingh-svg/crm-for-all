<?php

namespace App\Services;

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayService
{
    protected ?Api $api = null;

    public function isConfigured(): bool
    {
        return filled(config('razorpay.key_id')) && filled(config('razorpay.key_secret'));
    }

    public function keyId(): string
    {
        return (string) config('razorpay.key_id');
    }

    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        $order = $this->client()->order->create([
            'receipt' => $receipt,
            'amount' => $amountPaise,
            'currency' => config('razorpay.currency', 'INR'),
            'notes' => $notes,
        ]);

        return $order->toArray();
    }

    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        try {
            $this->client()->utility->verifyPaymentSignature([
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
            ]);

            return true;
        } catch (SignatureVerificationError) {
            return false;
        }
    }

    protected function client(): Api
    {
        if ($this->api === null) {
            $this->api = new Api(
                config('razorpay.key_id'),
                config('razorpay.key_secret')
            );
        }

        return $this->api;
    }
}
