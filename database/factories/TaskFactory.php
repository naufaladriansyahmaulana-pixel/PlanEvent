<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'assigned_to' => User::factory(),

            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),

            'deadline' => fake()
                ->dateTimeBetween('now', '+3 months')
                ->format('Y-m-d'),

            'status' => 'pending',
            'progress' => 0,
        ];
    }
}
