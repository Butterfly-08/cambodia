<?php

namespace Tests\Feature;

use App\Enums\DonationOrderStatus;
use App\Enums\PaymentStatus;
use App\Models\DonationOrder;
use App\Models\Payment;
use App\Models\User;
use App\Services\ReceiptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReceiptAndDonorIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_donor_can_download_own_receipt_pdf_and_cannot_access_another_donors_receipt(): void
    {
        Storage::fake('local');

        $donorA = User::factory()->create();
        $donorB = User::factory()->create();

        $order = DonationOrder::factory()->confirmed()->create([
            'user_id' => $donorA->id,
            'status' => DonationOrderStatus::Confirmed,
        ]);

        $payment = Payment::create([
            'donation_order_id' => $order->id,
            'provider' => 'sandbox',
            'provider_order_id' => 'sbx_order_test1',
            'provider_payment_id' => 'pay_test1',
            'gross_amount_paise' => $order->amount_paise,
            'net_amount_paise' => $order->amount_paise,
            'currency' => 'INR',
            'status' => PaymentStatus::Succeeded,
        ]);

        $receipt = app(ReceiptService::class)->issueForOrder($order, $payment);

        // Donor A can view and download PDF
        $this->actingAs($donorA)
            ->get(route('receipts.show', $receipt))
            ->assertOk()
            ->assertSee($receipt->receipt_number);

        $this->actingAs($donorA)
            ->get(route('receipts.download', $receipt))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Donor B is forbidden
        $this->actingAs($donorB)
            ->get(route('receipts.show', $receipt))
            ->assertForbidden();

        $this->actingAs($donorB)
            ->get(route('receipts.download', $receipt))
            ->assertForbidden();
    }
}

