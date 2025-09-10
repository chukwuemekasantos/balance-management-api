<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $balanceBefore = fake()->randomFloat(2, 0, 1000);
        $amount = fake()->randomFloat(2, 1, 100);
        $type = fake()->randomElement(['credit', 'debit']);
        $balanceAfter = $type === 'credit' ? $balanceBefore + $amount : $balanceBefore - $amount;

        return [
            'user_id' => User::factory(),
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => max(0, $balanceAfter),
            'description' => fake()->sentence(),
            'reference' =>  $type === 'credit' ? 'credit-transaction-' . Str::uuid() : 'debit-transaction-' . Str::uuid(),
        ];
    }
}
