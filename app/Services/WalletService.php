<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /** Credit a user's wallet and log the transaction. */
    public function credit(User $user, float $amount, string $reason, ?string $description = null, $source = null): WalletTransaction
    {
        return $this->move($user, 'credit', $amount, $reason, $description, $source);
    }

    /** Debit a user's wallet (throws if insufficient balance). */
    public function debit(User $user, float $amount, string $reason, ?string $description = null, $source = null): WalletTransaction
    {
        if ((float) $user->wallet_balance < $amount) {
            throw new \RuntimeException('Insufficient wallet balance.');
        }

        return $this->move($user, 'debit', $amount, $reason, $description, $source);
    }

    private function move(User $user, string $type, float $amount, string $reason, ?string $description, $source): WalletTransaction
    {
        return DB::transaction(function () use ($user, $type, $amount, $reason, $description, $source) {
            $user->refresh();
            $balance = (float) $user->wallet_balance + ($type === 'credit' ? $amount : -$amount);
            $user->forceFill(['wallet_balance' => $balance])->save();

            return $user->walletTransactions()->create([
                'type' => $type,
                'amount' => $amount,
                'balance_after' => $balance,
                'reason' => $reason,
                'description' => $description,
                'source_type' => $source ? $source::class : null,
                'source_id' => $source?->id,
            ]);
        });
    }
}
