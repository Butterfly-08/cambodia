<?php

use App\Enums\PaymentStatus;
use App\Enums\ReconciliationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_order_id')->constrained('donation_orders')->restrictOnDelete();
            $table->string('provider', 40)->index();
            $table->string('provider_order_id', 120)->nullable()->index();
            $table->string('provider_payment_id', 120)->nullable()->index();
            $table->string('settlement_reference', 120)->nullable();
            $table->unsignedBigInteger('gross_amount_paise');
            $table->unsignedBigInteger('gateway_fee_paise')->default(0);
            $table->unsignedBigInteger('net_amount_paise')->default(0);
            $table->string('currency', 3)->default('INR');
            $table->string('status', 30)->default(PaymentStatus::Initiated->value)->index();
            $table->string('reconciliation_status', 30)->default(ReconciliationStatus::Unreconciled->value)->index();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('failure_code', 80)->nullable();
            $table->string('failure_reason', 255)->nullable();
            $table->unsignedBigInteger('refunded_amount_paise')->default(0);
            $table->string('refund_reference', 120)->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'provider_order_id']);
        });

        Schema::create('payment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('provider', 40)->index();
            $table->string('provider_event_id', 160)->unique();
            $table->string('event_type', 80)->index();
            $table->json('payload_summary')->nullable();
            $table->string('processing_status', 30)->default('received')->index();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
    }
};

