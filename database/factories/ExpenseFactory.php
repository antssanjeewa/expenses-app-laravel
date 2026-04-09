<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account' => $this->faker->randomElement(['Cash', 'Com Bank', 'Union Bank', 'BOC']),
            'category' => $this->faker->randomElement(['Food', 'By Bus', 'Electricity Bill', 'Router Bill', 'Members', 'Salary']),
            'currency' => 'LKR',
            'amount' => $this->faker->randomFloat(2, 50, 5000),
            'ref_currency_amount' => function (array $attributes) {
                return $attributes['amount'];
            },
            'type' => $this->faker->randomElement(['Expense', 'Income']),
            'payment_type' => $this->faker->randomElement(['Cash', 'Transfer']),
            'note' => $this->faker->sentence(),
            'date' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'transfer' => false,
            'payee' => $this->faker->name(),
            'labels' => $this->faker->word(),
        ];
    }
}