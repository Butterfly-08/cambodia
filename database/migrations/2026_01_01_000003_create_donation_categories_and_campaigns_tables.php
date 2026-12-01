<?php

use App\Enums\CampaignStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ta')->nullable();
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('description_ta')->nullable();
            $table->string('icon', 60)->default('lotus');
            $table->boolean('is_restricted')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 30)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('temple_id')->nullable()->constrained('temples')->nullOnDelete();
            $table->foreignId('category_id')->constrained('donation_categories')->restrictOnDelete();
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('description_ta')->nullable();
            $table->longText('impact_details')->nullable();
            $table->longText('impact_details_ta')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedBigInteger('goal_amount_paise')->default(0);
            $table->unsignedBigInteger('min_amount_paise')->default(5100);
            $table->unsignedBigInteger('max_amount_paise')->default(50000000);
            $table->json('suggested_amounts')->nullable();
            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_restricted')->default(false);
            $table->string('status', 30)->default(CampaignStatus::Open->value)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured']);
            $table->index(['temple_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('donation_categories');
    }
};

