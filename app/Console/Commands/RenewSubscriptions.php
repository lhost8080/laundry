<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\WalletService;
use Illuminate\Console\Command;

class RenewSubscriptions extends Command
{
    protected $signature = 'subscriptions:renew';

    protected $description = 'Charge and renew due X-Laundry subscriptions from customer wallets';

    public function handle(WalletService $wallet): int
    {
        $due = Subscription::where('status', 'active')
            ->where('auto_renew', true)
            ->whereDate('next_renewal_at', '<=', now())
            ->with('user')
            ->get();

        $renewed = 0;
        $failed = 0;

        foreach ($due as $sub) {
            if (! $sub->user) {
                continue;
            }

            try {
                $wallet->debit($sub->user, (float) $sub->price, 'subscription', "Renewal: {$sub->plan_name}", $sub);
                $sub->update(['next_renewal_at' => now()->addDays($sub->interval_days)]);
                $renewed++;
            } catch (\RuntimeException $e) {
                // Insufficient balance — flag as past due for follow-up.
                $sub->update(['status' => 'past_due']);
                $failed++;
            }
        }

        $this->info("Renewed: {$renewed}, failed (insufficient balance): {$failed}.");

        return self::SUCCESS;
    }
}
