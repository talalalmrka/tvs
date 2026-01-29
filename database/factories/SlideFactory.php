<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TimeSlot;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Slide>
 */
class SlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['image', 'video']);

        return [
            'time_slot_id' => TimeSlot::factory(),
            'name' => $this->faker->sentence(3),
            'type' => $type,
            'duration' => $type === 'image' ? $this->faker->numberBetween(3, 8) : $this->faker->numberBetween(8, 15),
            'transition' => $this->faker->randomElement(['fade','slide','zoom']),
            'order' => 0,
            'is_active' => true,
        ];
    }
}
