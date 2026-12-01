<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DonationCategory>
 */
class DonationCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'name_ta' => 'நன்கொடை பிரிவு',
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(12),
            'description_ta' => 'கோயில் சேவைகளுக்கான நன்கொடை பிரிவு.',
            'icon' => 'lotus',
            'is_restricted' => false,
            'sort_order' => 1,
            'status' => 'active',
        ];
    }
}

