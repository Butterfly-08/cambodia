<?php

use App\Enums\TempleStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temples', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ta')->nullable();
            $table->string('slug')->unique();
            $table->string('deity')->index();
            $table->string('deity_ta')->nullable();
            $table->string('state', 100)->index();
            $table->string('district', 100)->index();
            $table->text('address')->nullable();
            $table->string('timings')->nullable();
            $table->json('ritual_schedule')->nullable();
            $table->text('short_description');
            $table->text('short_description_ta')->nullable();
            $table->longText('history')->nullable();
            $table->longText('history_ta')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 40)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->boolean('is_verified')->default(false)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status', 30)->default(TempleStatus::Draft->value)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured']);
            $table->index(['state', 'district']);
        });

        Schema::create('temple_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('temple_id')->constrained('temples')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('alt_text');
            $table->string('alt_text_ta')->nullable();
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->string('status', 30)->default('published');
            $table->timestamps();

            $table->index(['temple_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temple_images');
        Schema::dropIfExists('temples');
    }
};

