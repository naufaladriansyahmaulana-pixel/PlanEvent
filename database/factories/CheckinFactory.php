<?php

namespace Database\Factories;

use App\Models\EventPass;
use Illuminate\Database\Eloquent\Factories\Factory;

class CheckinFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_pass_id' => EventPass::factory(),

            'checked_in_at' => now(),

            'checkin_status' => 'checked_in',
        ];
    }
}
