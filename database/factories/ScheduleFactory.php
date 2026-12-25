<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),

            'title' => fake()->sentence(3),

            'schedule_date' => fake()
                ->dateTimeBetween('now', '+6 months')
                ->format('Y-m-d'),

            'start_time' => '09:00:00',
            'end_time' => '10:00:00',

            'location' => fake()->address(),
            'description' => fake()->paragraph(),
        ];
    }
}
