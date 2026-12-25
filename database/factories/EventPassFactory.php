<?php

namespace Database\Factories;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventPassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'registration_id' => Registration::factory(),

            'pass_code' => strtoupper(
                'PASS-'.Str::random(10)
            ),

            'qr_token' => Str::uuid(),

            'issued_at' => now(),
        ];
    }
}
