<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\LoyaltyService;

class OrderObserver
{
    public function __construct(private LoyaltyService $loyalty)
    {
    }

    public function updated(Order $order): void
    {
        // Award loyalty + referral rewards the first time an order is completed.
        if ($order->wasChanged('status') && in_array($order->status, ['delivered', 'completed'], true)) {
            $this->loyalty->handleOrderCompleted($order);
        }
    }
}
