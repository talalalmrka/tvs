<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Screen;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startHour = $this->faker->numberBetween(6, 18);
        $endHour   = $startHour + $this->faker->numberBetween(1, 4);

        return [
            'screen_id' => Screen::factory(), // سينشأ Screen تلقائي
            'name' => $this->faker->randomElement(['Breakfast','Lunch','Dinner','Evening Promo']),
            'start_time' => sprintf('%02d:00:00', $startHour),
            'end_time' => sprintf('%02d:00:00', $endHour),
            'slide_duration' => $this->faker->numberBetween(5, 10),
            'priority' => 1,
            'is_active' => true,
        ];
    }
}
