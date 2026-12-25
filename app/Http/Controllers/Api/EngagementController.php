<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PricingPlan;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class EngagementController extends Controller
{
    public function redeemLoyalty(Request $request, LoyaltyService $loyalty)
    {
        $data = $request->validate(['points' => ['required', 'integer', 'min:1']]);
        $value = $loyalty->redeem($request->user(), (int) $data['points']);

        return response()->json(['message' => 'Redeemed.', 'credited' => $value, 'balance' => (float) $request->user()->fresh()->wallet_balance]);
    }

    public function reviewOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless(in_array($order->status, ['delivered', 'completed']), 422, 'Order not completed.');
        abort_if($order->review()->exists(), 422, 'Already reviewed.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $order->review()->create(array_merge($data, [
            'user_id' => $request->user()->id,
            'service_id' => optional($order->items->first())->service_id,
            'author_name' => $request->user()->name,
            'is_approved' => false,
        ]));

        return response()->json(['message' => 'Review submitted for moderation.'], 201);
    }

    public function subscriptions(Request $request)
    {
        return response()->json([
            'plans' => PricingPlan::active()->where('is_subscription', true)->ordered()->get(['id', 'name', 'price', 'period', 'features']),
            'mine' => $request->user()->subscriptions()->latest()->get(['id', 'plan_name', 'price', 'status', 'next_renewal_at']),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['pricing_plan_id' => ['required', 'exists:pricing_plans,id']]);
        $plan = PricingPlan::findOrFail($data['pricing_plan_id']);

        $sub = $request->user()->subscriptions()->create([
            'pricing_plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'price' => $plan->price,
            'interval_days' => $plan->interval_days ?: 30,
            'status' => 'active',
            'started_at' => now(),
            'next_renewal_at' => now()->addDays($plan->interval_days ?: 30),
        ]);

        return response()->json(['message' => 'Subscribed.', 'subscription_id' => $sub->id], 201);
    }
}
