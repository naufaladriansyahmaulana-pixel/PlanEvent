<?php

namespace Database\Factories;

use App\Models\BudgetCategory;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'category_id' => BudgetCategory::factory(),

            'type' => fake()->randomElement([
                'income',
                'expense',
            ]),

            'transaction_name' => fake()->sentence(3),

            'amount' => fake()->randomFloat(2, 10000, 5000000),

            'description' => fake()->sentence(),

            'transaction_date' => fake()
                ->dateTimeBetween('-3 months', 'now')
                ->format('Y-m-d'),
        ];
    }
}
