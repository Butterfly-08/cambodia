<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 40)->default(UserRole::Donor->value)->after('password')->index();
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('preferred_locale', 10)->default('en')->after('phone');
            $table->boolean('is_active')->default(true)->after('preferred_locale')->index();
            $table->boolean('reduced_motion_preference')->default(false)->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('reduced_motion_preference');
            $table->timestamp('deactivated_at')->nullable()->after('last_login_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'preferred_locale',
                'is_active',
                'reduced_motion_preference',
                'last_login_at',
                'deactivated_at',
            ]);
        });
    }
};

