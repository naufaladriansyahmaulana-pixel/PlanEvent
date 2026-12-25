<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizerRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => 'pending',
            'reason' => fake()->paragraph(),
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }
}
