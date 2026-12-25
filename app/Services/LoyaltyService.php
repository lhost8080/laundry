<?php

namespace App\Services;

use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\User;

class LoyaltyService
{
    public function __construct(private WalletService $wallet)
    {
    }

    public function award(User $user, int $points, string $reason, $source = null, ?string $description = null): void
    {
        if ($points === 0) {
            return;
        }

        $user->increment('loyalty_points', $points);
        $this->log($user, $points, $reason, $source, $description);
    }

    /** Redeem points for wallet credit. Returns the naira value credited. */
    public function redeem(User $user, int $points): float
    {
        $points = min($points, (int) $user->loyalty_points);
        abort_if($points <= 0, 422, 'No points to redeem.');

        $value = round($points * (float) setting('loyalty_redeem_value', 1), 2);

        $user->decrement('loyalty_points', $points);
        $this->log($user, -$points, 'redemption', null, "Redeemed for wallet credit");
        $this->wallet->credit($user, $value, 'bonus', 'Loyalty points redemption');

        return $value;
    }

    /** Award points + referral bonus when an order is completed. Idempotent. */
    public function handleOrderCompleted(Order $order): void
    {
        $customer = $order->customer;
        if (! $customer) {
            return;
        }

        // Only once per order.
        if (LoyaltyTransaction::where('source_type', Order::class)->where('source_id', $order->id)->exists()) {
            return;
        }

        if (! module_enabled('loyalty')) {
            return;
        }

        $rate = max(1, (float) setting('loyalty_earn_rate', 100)); // 1 point per ₦rate
        $points = (int) floor((float) $order->total / $rate);
        $this->award($customer, $points, 'order', $order, "Points for order {$order->order_number}");

        // Reward the referrer on the referred user's first completed order.
        $this->rewardReferrer($customer);
    }

    private function rewardReferrer(User $user): void
    {
        if (! $user->referred_by) {
            return;
        }

        $alreadyRewarded = LoyaltyTransaction::where('user_id', $user->referred_by)
            ->where('reason', 'referral')
            ->where('source_type', User::class)->where('source_id', $user->id)->exists();

        if ($alreadyRewarded) {
            return;
        }

        $referrer = User::find($user->referred_by);
        if ($referrer) {
            $bonus = (int) setting('referral_bonus_points', 100);
            $this->award($referrer, $bonus, 'referral', $user, "Referral bonus for {$user->name}");
        }
    }

    private function log(User $user, int $points, string $reason, $source, ?string $description): void
    {
        LoyaltyTransaction::create([
            'user_id' => $user->id,
            'points' => $points,
            'reason' => $reason,
            'source_type' => $source ? $source::class : null,
            'source_id' => $source?->id,
            'description' => $description,
        ]);
    }
}
