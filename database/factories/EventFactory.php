<?php

namespace Database\Factories;

use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organizer_id' => User::factory()->organizer(),
            'category_id' => EventCategory::factory(),

            'name' => fake()->sentence(3),
            'event_date' => fake()->dateTimeBetween('now', '+6 months')->format('Y-m-d'),

            'start_time' => '09:00:00',
            'end_time' => '17:00:00',

            'location' => fake()->address(),
            'description' => fake()->paragraph(),

            'status' => 'draft',
        ];
    }
}
