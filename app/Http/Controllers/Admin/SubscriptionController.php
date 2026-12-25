<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('admin.subscriptions', [
            'subscriptions' => Subscription::with('user')->latest()->paginate(20),
        ]);
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->update(['status' => 'cancelled', 'auto_renew' => false]);

        return back()->with('success', 'Subscription cancelled.');
    }
}
