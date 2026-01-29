<?php

namespace Database\Seeders;

use App\Models\Screen;
use App\Models\Slide;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScreenSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        Screen::factory()
            ->count(5)
            ->user($user)
            ->has(
                TimeSlot::factory()
                    ->count(3)
                    ->afterCreating(function (TimeSlot $timeSlot) {
                        $slides = Slide::factory()
                            ->count(5)
                            ->for($timeSlot)
                            ->create();

                        $slides->each(function (Slide $slide, int $index) {
                            $slide->update([
                                'order' => $index,
                            ]);
                        });
                    }),
                'timeSlots'
            )
            ->create();
    }
}