<?php

use App\Enums\DonationOrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('temple_id')->nullable()->constrained('temples')->restrictOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('donation_categories')->restrictOnDelete();

            // Historical snapshots so temple/campaign edits never rewrite past receipts
            $table->string('temple_name_snapshot')->nullable();
            $table->string('campaign_title_snapshot');
            $table->string('purpose_snapshot');

            $table->unsignedBigInteger('amount_paise');
            $table->string('currency', 3)->default('INR');

            // Receipt & legal donor details (kept separate from public display)
            $table->string('donor_legal_name');
            $table->string('donor_email')->index();
            $table->string('donor_phone', 30)->nullable();
            $table->text('donor_address')->nullable();
            $table->string('donor_pan', 20)->nullable();

            // Privacy-aware public display preferences (default anonymous)
            $table->string('public_display_name', 120)->nullable();
            $table->boolean('is_anonymous')->default(true);
            $table->string('sankalpa_name', 160)->nullable();
            $table->string('sankalpa_gotra', 100)->nullable();

            $table->string('status', 30)->default(DonationOrderStatus::Created->value)->index();
            $table->text('internal_notes')->nullable();
            $table->timestamp('confirmed_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['campaign_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_orders');
    }
};

