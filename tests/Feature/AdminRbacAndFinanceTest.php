<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\DonationOrder;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRbacAndFinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_available_to_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin Sign In')
            ->assertSee(route('admin.login.store'), false);
    }

    public function test_staff_can_sign_in_through_admin_login(): void
    {
        $staff = User::factory()->create(['role' => UserRole::FinanceReviewer]);

        $this->post(route('admin.login.store'), [
            'email' => $staff->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_last_activity_at');

        $this->assertAuthenticatedAs($staff);
    }

    public function test_donor_cannot_sign_in_through_admin_login(): void
    {
        $donor = User::factory()->create(['role' => UserRole::Donor]);

        $this->post(route('admin.login.store'), [
            'email' => $donor->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_donor_can_continue_using_regular_sign_in(): void
    {
        $donor = User::factory()->create(['role' => UserRole::Donor]);

        $this->post(route('login'), [
            'email' => $donor->email,
            'password' => 'password',
        ])->assertRedirect(route('donor.dashboard'));

        $this->assertAuthenticatedAs($donor);
    }

    public function test_donor_cannot_access_admin_routes_and_support_agent_cannot_access_finance(): void
    {
        $donor = User::factory()->create(['role' => UserRole::Donor]);
        $support = User::factory()->create(['role' => UserRole::SupportAgent]);
        $finance = User::factory()->create(['role' => UserRole::FinanceReviewer]);

        $this->actingAs($donor)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($support)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($support)->get(route('admin.finance.index'))->assertForbidden();
        $this->actingAs($finance)->get(route('admin.finance.index'))->assertOk();
    }

    public function test_finance_reviewer_reconciliation_and_csv_export_create_audit_logs(): void
    {
        $finance = User::factory()->create(['role' => UserRole::FinanceReviewer]);
        $order = DonationOrder::factory()->confirmed()->create();
        $payment = Payment::create([
            'donation_order_id' => $order->id,
            'provider' => 'sandbox',
            'provider_order_id' => 'sbx_fin_001',
            'gross_amount_paise' => $order->amount_paise,
            'net_amount_paise' => $order->amount_paise,
            'currency' => 'INR',
        ]);

        $this->actingAs($finance)
            ->post(route('admin.finance.reconcile', $payment), [
                'reconciliation_status' => 'matched',
                'settlement_reference' => 'STL-2026-01',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $finance->id,
            'action' => 'payment.reconciled',
        ]);

        $this->actingAs($finance)
            ->get(route('admin.finance.export'))
            ->assertOk();

        $this->assertTrue(AuditLog::where('action', 'finance.report_exported')->exists());
    }
}

