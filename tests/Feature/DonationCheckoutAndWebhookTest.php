<?php

namespace Tests\Feature;

use App\Enums\CampaignStatus;
use App\Enums\DonationOrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Campaign;
use App\Models\DonationOrder;
use App\Models\PaymentEvent;
use App\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class DonationCheckoutAndWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_validates_amount_policy_and_creates_idempotent_order(): void
    {
        $campaign = Campaign::factory()->create([
            'status' => CampaignStatus::Open,
            'min_amount_paise' => 10000,
            'max_amount_paise' => 1000000,
        ]);

        // Reject out-of-range amount and missing policy acknowledgement
        $this->post(route('donations.store', $campaign->slug), [
            'idempotency_key' => (string) Str::uuid(),
            'amount_inr' => 10,
            'donor_legal_name' => 'Test Devotee',
            'donor_email' => 'devotee@example.com',
        ])->assertSessionHasErrors(['amount_inr', 'policy_acknowledged']);

        $key = (string) Str::uuid();
        $payload = [
            'idempotency_key' => $key,
            'amount_inr' => 501,
            'donor_legal_name' => 'Arun Kumar',
            'donor_email' => 'arun@example.com',
            'is_anonymous' => true,
            'policy_acknowledged' => '1',
        ];

        $this->post(route('donations.store', $campaign->slug), $payload)->assertRedirect();
        $this->post(route('donations.store', $campaign->slug), $payload)->assertRedirect();

        $this->assertEquals(1, DonationOrder::where('idempotency_key', $key)->count());
    }

    public function test_webhook_rejects_invalid_signature_and_processes_valid_webhook_idempotently(): void
    {
        Notification::fake();
        config(['temple.payment.sandbox.webhook_secret' => 'whsec_test_key']);

        $campaign = Campaign::factory()->create(['status' => CampaignStatus::Open]);
        $key = (string) Str::uuid();

        $this->post(route('donations.store', $campaign->slug), [
            'idempotency_key' => $key,
            'amount_inr' => 1001,
            'donor_legal_name' => 'Meera Devi',
            'donor_email' => 'meera@example.com',
            'policy_acknowledged' => '1',
        ])->assertRedirect();

        $order = DonationOrder::where('idempotency_key', $key)->firstOrFail();
        $payment = $order->latestPayment;

        $webhookPayload = json_encode([
            'event_id' => 'evt_unique_001',
            'event_type' => 'payment.succeeded',
            'provider_order_id' => $payment->provider_order_id,
            'provider_payment_id' => 'pay_123456',
            'amount_paise' => $order->amount_paise,
            'currency' => 'INR',
            'gateway_fee_paise' => 2002,
        ]);

        // Invalid signature rejected
        $this->postJson(route('webhooks.payment', 'sandbox'), json_decode($webhookPayload, true), [
            'X-Webhook-Signature' => 'bad_signature',
        ])->assertStatus(401);

        $order->refresh();
        $this->assertEquals(DonationOrderStatus::PendingPayment, $order->status);

        // Valid signature accepted (sent twice to verify idempotency)
        $sig = hash_hmac('sha256', $webhookPayload, 'whsec_test_key');

        $this->call('POST', route('webhooks.payment', 'sandbox'), [], [], [], [
            'HTTP_X_WEBHOOK_SIGNATURE' => $sig,
            'CONTENT_TYPE' => 'application/json',
        ], $webhookPayload)->assertStatus(202);

        $this->call('POST', route('webhooks.payment', 'sandbox'), [], [], [], [
            'HTTP_X_WEBHOOK_SIGNATURE' => $sig,
            'CONTENT_TYPE' => 'application/json',
        ], $webhookPayload)->assertStatus(202);

        $order->refresh();
        $payment->refresh();

        $this->assertEquals(DonationOrderStatus::Confirmed, $order->status);
        $this->assertEquals(PaymentStatus::Succeeded, $payment->status);
        $this->assertEquals(1, Receipt::where('donation_order_id', $order->id)->count());
        $this->assertEquals(1, PaymentEvent::where('provider_event_id', 'evt_unique_001')->count());
    }
}

