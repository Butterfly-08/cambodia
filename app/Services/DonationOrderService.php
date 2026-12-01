<?php

namespace App\Services;

use App\Enums\DonationOrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Campaign;
use App\Models\ConsentRecord;
use App\Models\DonationOrder;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DonationOrderService
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: DonationOrder, payment: Payment, checkout_payload: array<string, mixed>}
     */
    public function createOrder(Campaign $campaign, array $data, ?User $user = null): array
    {
        if (! $campaign->isAcceptingDonations()) {
            throw ValidationException::withMessages([
                'campaign_id' => __('donations.campaign_closed'),
            ]);
        }

        $amountPaise = (int) round(((float) $data['amount_inr']) * 100);
        if ($amountPaise < $campaign->min_amount_paise || $amountPaise > $campaign->max_amount_paise) {
            throw ValidationException::withMessages([
                'amount_inr' => __('donations.amount_out_of_range', [
                    'min' => number_format($campaign->min_amount_paise / 100, 0),
                    'max' => number_format($campaign->max_amount_paise / 100, 0),
                ]),
            ]);
        }

        $idempotencyKey = (string) ($data['idempotency_key'] ?? Str::uuid());

        $existing = DonationOrder::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            $payment = $existing->latestPayment ?? $this->createGatewayPayment($existing);

            return [
                'order' => $existing,
                'payment' => $payment,
                'checkout_payload' => [
                    'provider' => $payment->provider,
                    'provider_order_id' => $payment->provider_order_id,
                    'amount_paise' => $existing->amount_paise,
                    'currency' => $existing->currency,
                    'reference' => $existing->reference,
                ],
            ];
        }

        return DB::transaction(function () use ($campaign, $data, $user, $amountPaise, $idempotencyKey) {
            $campaign->loadMissing(['temple', 'category']);

            $order = DonationOrder::create([
                'reference' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'idempotency_key' => $idempotencyKey,
                'user_id' => $user?->id,
                'temple_id' => $campaign->temple_id,
                'campaign_id' => $campaign->id,
                'category_id' => $campaign->category_id,
                'temple_name_snapshot' => $campaign->temple?->name,
                'campaign_title_snapshot' => $campaign->title,
                'purpose_snapshot' => $campaign->category?->name ?? 'Temple Seva',
                'amount_paise' => $amountPaise,
                'currency' => config('temple.currency', 'INR'),
                'donor_legal_name' => trim((string) $data['donor_legal_name']),
                'donor_email' => strtolower(trim((string) $data['donor_email'])),
                'donor_phone' => isset($data['donor_phone']) ? trim((string) $data['donor_phone']) : null,
                'donor_address' => isset($data['donor_address']) ? trim((string) $data['donor_address']) : null,
                'donor_pan' => isset($data['donor_pan']) ? strtoupper(trim((string) $data['donor_pan'])) : null,
                'public_display_name' => isset($data['public_display_name']) ? trim((string) $data['public_display_name']) : null,
                'is_anonymous' => (bool) ($data['is_anonymous'] ?? true),
                'sankalpa_name' => isset($data['sankalpa_name']) ? trim((string) $data['sankalpa_name']) : null,
                'sankalpa_gotra' => isset($data['sankalpa_gotra']) ? trim((string) $data['sankalpa_gotra']) : null,
                'status' => DonationOrderStatus::PendingPayment,
            ]);

            ConsentRecord::create([
                'user_id' => $user?->id,
                'donation_order_id' => $order->id,
                'consent_type' => 'policy_acknowledgement',
                'granted' => (bool) ($data['policy_acknowledged'] ?? false),
                'ip_address' => request()?->ip(),
                'user_agent' => Str::limit((string) request()?->userAgent(), 490),
                'recorded_at' => now(),
            ]);

            ConsentRecord::create([
                'user_id' => $user?->id,
                'donation_order_id' => $order->id,
                'consent_type' => 'marketing_updates',
                'granted' => (bool) ($data['marketing_opt_in'] ?? false),
                'ip_address' => request()?->ip(),
                'user_agent' => Str::limit((string) request()?->userAgent(), 490),
                'recorded_at' => now(),
            ]);

            $gatewayData = $this->gateway->createOrder($order);

            $payment = Payment::create([
                'donation_order_id' => $order->id,
                'provider' => $this->gateway->providerName(),
                'provider_order_id' => $gatewayData['provider_order_id'],
                'gross_amount_paise' => $order->amount_paise,
                'gateway_fee_paise' => 0,
                'net_amount_paise' => $order->amount_paise,
                'currency' => $order->currency,
                'status' => PaymentStatus::Initiated,
            ]);

            return [
                'order' => $order,
                'payment' => $payment,
                'checkout_payload' => $gatewayData['checkout_payload'],
            ];
        });
    }

    public function createGatewayPayment(DonationOrder $order): Payment
    {
        $gatewayData = $this->gateway->createOrder($order);

        return Payment::create([
            'donation_order_id' => $order->id,
            'provider' => $this->gateway->providerName(),
            'provider_order_id' => $gatewayData['provider_order_id'],
            'gross_amount_paise' => $order->amount_paise,
            'gateway_fee_paise' => 0,
            'net_amount_paise' => $order->amount_paise,
            'currency' => $order->currency,
            'status' => PaymentStatus::Initiated,
        ]);
    }
}

