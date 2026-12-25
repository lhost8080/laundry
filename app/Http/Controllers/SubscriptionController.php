<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        abort_unless(module_enabled('subscriptions'), 404);
    }

    public function index()
    {
        return view('customer.subscriptions', [
            'subscriptions' => auth()->user()->subscriptions()->latest()->get(),
            'plans' => PricingPlan::active()->where('is_subscription', true)->ordered()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pricing_plan_id' => ['required', 'exists:pricing_plans,id'],
        ]);

        $plan = PricingPlan::findOrFail($data['pricing_plan_id']);

        auth()->user()->subscriptions()->create([
            'pricing_plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'price' => $plan->price,
            'interval_days' => $plan->interval_days ?: 30,
            'status' => 'active',
            'started_at' => now(),
            'next_renewal_at' => now()->addDays($plan->interval_days ?: 30),
        ]);

        return back()->with('status', "Subscribed to {$plan->name}.");
    }

    public function cancel(Subscription $subscription)
    {
        abort_unless($subscription->user_id === auth()->id(), 403);

        $subscription->update(['status' => 'cancelled', 'auto_renew' => false]);

        return back()->with('status', 'Subscription cancelled.');
    }
}
