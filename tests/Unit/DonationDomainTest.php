<?php

namespace Tests\Unit;

use App\Enums\CampaignStatus;
use App\Enums\DonationOrderStatus;
use App\Enums\UserRole;
use App\Models\Campaign;
use App\Services\Payment\SandboxRazorpayAdapter;
use Tests\TestCase;

class DonationDomainTest extends TestCase
{
    public function test_campaign_accepts_donations_only_when_open_and_within_dates(): void
    {
        $open = new Campaign([
            'status' => CampaignStatus::Open,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);
        $this->assertTrue($open->isAcceptingDonations());

        $paused = new Campaign(['status' => CampaignStatus::Paused]);
        $this->assertFalse($paused->isAcceptingDonations());

        $expired = new Campaign([
            'status' => CampaignStatus::Open,
            'ends_at' => now()->subMinute(),
        ]);
        $this->assertFalse($expired->isAcceptingDonations());
    }

    public function test_donation_order_retryable_and_terminal_states(): void
    {
        $this->assertTrue(DonationOrderStatus::PendingPayment->isRetryable());
        $this->assertTrue(DonationOrderStatus::Failed->isRetryable());
        $this->assertFalse(DonationOrderStatus::Confirmed->isRetryable());
        $this->assertTrue(DonationOrderStatus::Confirmed->isTerminal());
        $this->assertTrue(DonationOrderStatus::Refunded->isTerminal());
    }

    public function test_role_permissions_enforce_least_privilege(): void
    {
        $this->assertFalse(UserRole::SupportAgent->hasPermission('finance.refund'));
        $this->assertTrue(UserRole::SupportAgent->hasPermission('support.manage'));
        $this->assertTrue(UserRole::FinanceReviewer->hasPermission('finance.reconcile'));
        $this->assertFalse(UserRole::FinanceReviewer->hasPermission('temples.publish'));
        $this->assertFalse(UserRole::Donor->hasPermission('admin.dashboard.view'));
    }

    public function test_sandbox_webhook_signature_verification(): void
    {
        config(['temple.payment.sandbox.webhook_secret' => 'test_secret_123']);
        $adapter = new SandboxRazorpayAdapter;
        $payload = json_encode(['event_id' => 'evt_1']);
        $validSig = hash_hmac('sha256', $payload, 'test_secret_123');

        $this->assertTrue($adapter->verifyWebhookSignature($payload, $validSig));
        $this->assertFalse($adapter->verifyWebhookSignature($payload, 'invalid_sig'));
        $this->assertFalse($adapter->verifyWebhookSignature($payload, ''));
    }
}

