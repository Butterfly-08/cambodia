<?php

namespace App\Services\Payment;

use App\Models\DonationOrder;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    public function providerName(): string;

    /**
     * Create a server-side payment order/intent with the gateway.
     *
     * @return array{provider_order_id: string, checkout_payload: array<string, mixed>}
     */
    public function createOrder(DonationOrder $order): array;

    /**
     * Cryptographically verify an incoming webhook signature.
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature): bool;

    /**
     * Fetch authoritative payment status from provider API for reconciliation.
     *
     * @return array{status: string, provider_payment_id: ?string, gateway_fee_paise: int, settlement_reference: ?string}
     */
    public function fetchPaymentStatus(Payment $payment): array;

    /**
     * Initiate a refund via provider API.
     *
     * @return array{refund_reference: string, status: string}
     */
    public function refund(Payment $payment, int $amountPaise, string $reason): array;
}
