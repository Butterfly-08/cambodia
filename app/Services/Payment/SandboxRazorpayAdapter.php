<?php

namespace App\Services\Payment;

use App\Models\DonationOrder;
use App\Models\Payment;
use Illuminate\Support\Str;

class SandboxRazorpayAdapter implements PaymentGatewayInterface
{
    public function providerName(): string
    {
        return 'sandbox';
    }

    public function createOrder(DonationOrder $order): array
    {
        $providerOrderId = 'sbx_order_'.strtoupper(Str::random(14));

        return [
            'provider_order_id' => $providerOrderId,
            'checkout_payload' => [
                'provider' => $this->providerName(),
                'key_id' => config('temple.payment.sandbox.key_id'),
                'provider_order_id' => $providerOrderId,
                'amount_paise' => $order->amount_paise,
                'currency' => $order->currency,
                'reference' => $order->reference,
            ],
        ];
    }

    public function verifyWebhookSignature(string $rawPayload, string $signature): bool
    {
        $secret = (string) config('temple.payment.sandbox.webhook_secret');
        if ($secret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, $signature);
    }

    public function fetchPaymentStatus(Payment $payment): array
    {
        return [
            'status' => $payment->status->value,
            'provider_payment_id' => $payment->provider_payment_id,
            'gateway_fee_paise' => $payment->gateway_fee_paise,
            'settlement_reference' => $payment->settlement_reference,
        ];
    }

    public function refund(Payment $payment, int $amountPaise, string $reason): array
    {
        return [
            'refund_reference' => 'sbx_rfnd_'.strtoupper(Str::random(12)),
            'status' => 'refunded',
        ];
    }
}
