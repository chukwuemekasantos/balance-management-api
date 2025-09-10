<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class BalanceService
{


    public function getBalance(User $user): float
    {
        return $user->fresh()->balance;
    }

    public function getTransactionHistory(User $user, int $limit = 50): array
    {
        $transactions = $user->transactions()
            ->take($limit)
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'balance_before' => $transaction->balance_before,
                    'balance_after' => $transaction->balance_after,
                    'description' => $transaction->description,
                    'reference' => $transaction->reference,
                    'created_at' => $transaction->created_at->toISOString(),
                ];
            });

        return $transactions->toArray();
    }

    public function processTransaction(
        User $user,
        string $type,
        float $amount,
        string $description = null
    ): Transaction {

        if ($amount <= 0) {
            throw new Exception('Amount must be greater than zero');
        }

        return DB::transaction(function () use ($user, $type, $amount, $description) {
            // Lock the user row for update to prevent concurrent modifications
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->first();

            if (!$lockedUser) {
                throw new Exception('User not found');
            }

            $balanceBefore = $lockedUser->balance;
            $balanceAfter = $type === 'credit'
                ? $balanceBefore + $amount
                : $balanceBefore - $amount;

            // Prevent negative balance for debit transactions
            if ($type === 'debit' && $balanceAfter < 0) {
                throw new Exception('Insufficient balance');
            }

            // Update user balance
            $lockedUser->balance = $balanceAfter;
            $lockedUser->save();

            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $lockedUser->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
                'reference' => $type === 'credit' ? 'credit-transaction-' . Str::uuid() : 'debit-transaction-' . Str::uuid()
            ]);

            Log::info('Transaction processed', [
                'user_id' => $lockedUser->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference' => $transaction->reference,
            ]);

            return $transaction;
        });
    }
}
