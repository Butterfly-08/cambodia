<?php

namespace Database\Factories;

use App\Enums\CampaignStatus;
use App\Models\DonationCategory;
use App\Models\Temple;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class CampaignFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->unique()->words(4, true).' Seva';

        return [
            'temple_id' => Temple::factory(),
            'category_id' => DonationCategory::factory(),
            'title' => Str::title($title),
            'title_ta' => 'சிறப்பு சேவை திட்டம்',
            'slug' => Str::slug($title).'-'.$this->faker->unique()->numberBetween(100, 999),
            'description' => $this->faker->paragraph(),
            'description_ta' => 'கோயில் வழிபாடு மற்றும் அன்னதான சேவைக்கான மாதிரி திட்டம்.',
            'impact_details' => 'Funds are allocated directly to the stated temple purpose under trust oversight.',
            'goal_amount_paise' => 50000000, // ₹5,00,000
            'min_amount_paise' => 5100,      // ₹51
            'max_amount_paise' => 50000000,  // ₹5,00,000
            'suggested_amounts' => [251, 501, 1001, 2501, 5001],
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonths(3),
            'is_featured' => false,
            'is_restricted' => true,
            'status' => CampaignStatus::Open,
        ];
    }

    public function paused(): static
    {
        return $this->state(fn () => ['status' => CampaignStatus::Paused]);
    }

    public function completed(): static
    {
        return $this->state(fn () => ['status' => CampaignStatus::Completed]);
    }
}

