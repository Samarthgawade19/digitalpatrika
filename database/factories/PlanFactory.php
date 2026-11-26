<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'code' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'name' => Str::title($name),
            'price' => fake()->randomElement([0, 49900, 99900, 149900]),
            'currency' => 'INR',
            'validity_days' => 180,
            'max_gallery_images' => 10,
            'max_events' => 5,
            'allows_music' => true,
            'allows_video' => true,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function free(): static
    {
        return $this->state(fn () => ['price' => 0]);
    }

    public function paid(int $priceInPaise = 49900): static
    {
        return $this->state(fn () => ['price' => $priceInPaise]);
    }
}
