<?php

use App\Enums\SupportTicketStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('donation_order_id')->nullable()->constrained('donation_orders')->nullOnDelete();
            $table->foreignId('temple_id')->nullable()->constrained('temples')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('category', 60)->index(); // receipt_correction, refund_request, temple_info_report, general
            $table->string('subject');
            $table->text('message');
            $table->string('status', 30)->default(SupportTicketStatus::Open->value)->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('content_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->longText('body');
            $table->longText('body_ta')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->string('status', 30)->default('published')->index();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 30)->default('string');
            $table->string('group', 60)->default('general')->index();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('content_pages');
        Schema::dropIfExists('support_tickets');
    }
};

