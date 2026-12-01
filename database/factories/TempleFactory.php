<?php

namespace Database\Factories;

use App\Enums\TempleStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Temple>
 */
class TempleFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true).' Temple';

        return [
            'name' => Str::title($name),
            'name_ta' => 'மாதிரி திருக்கோயில்',
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(100, 999),
            'deity' => $this->faker->randomElement(['Lord Shiva', 'Lord Vishnu', 'Goddess Parvati', 'Lord Murugan', 'Lord Ganesha']),
            'deity_ta' => 'சிவபெருமான்',
            'state' => $this->faker->randomElement(['Tamil Nadu', 'Karnataka', 'Andhra Pradesh', 'Kerala']),
            'district' => $this->faker->randomElement(['Chennai', 'Madurai', 'Thanjavur', 'Kanchipuram', 'Tiruchirappalli']),
            'address' => $this->faker->streetAddress(),
            'timings' => '06:00 AM - 12:00 PM, 04:30 PM - 08:30 PM',
            'ritual_schedule' => [
                ['time' => '06:30', 'name' => 'Ushakala Pooja', 'timezone' => 'Asia/Kolkata'],
                ['time' => '12:00', 'name' => 'Uchikala Pooja', 'timezone' => 'Asia/Kolkata'],
                ['time' => '18:30', 'name' => 'Sayarakshai Pooja', 'timezone' => 'Asia/Kolkata'],
            ],
            'short_description' => $this->faker->sentence(16),
            'short_description_ta' => 'பக்தர்கள் வழிபாடு மற்றும் அன்னதான சேவைகளுக்கான மாதிரி திருக்கோயில்.',
            'history' => $this->faker->paragraphs(2, true),
            'is_verified' => true,
            'is_featured' => false,
            'status' => TempleStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => TempleStatus::Draft, 'is_verified' => false]);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['status' => TempleStatus::Archived]);
    }
}

