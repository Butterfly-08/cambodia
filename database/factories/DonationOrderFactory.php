<?php

namespace Database\Factories;

use App\Enums\DonationOrderStatus;
use App\Models\Campaign;
use App\Models\DonationCategory;
use App\Models\Temple;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DonationOrder>
 */
class DonationOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'idempotency_key' => (string) Str::uuid(),
            'user_id' => User::factory(),
            'temple_id' => Temple::factory(),
            'campaign_id' => Campaign::factory(),
            'category_id' => DonationCategory::factory(),
            'temple_name_snapshot' => 'Sample Heritage Temple',
            'campaign_title_snapshot' => 'Sample Annadanam Seva',
            'purpose_snapshot' => 'Annadanam & Food Seva',
            'amount_paise' => 100100, // ₹1,001
            'currency' => 'INR',
            'donor_legal_name' => $this->faker->name(),
            'donor_email' => $this->faker->safeEmail(),
            'donor_phone' => '+91 9876543210',
            'is_anonymous' => true,
            'status' => DonationOrderStatus::Created,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn () => [
            'status' => DonationOrderStatus::Confirmed,
            'confirmed_at' => now(),
        ]);
    }
}

