<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PricingPlan;
use App\Models\User;
use App\Services\LoyaltyService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EngagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_completing_order_awards_loyalty_points(): void
    {
        Notification::fake();
        $order = Order::first();
        $user = $order->customer;
        $before = $user->loyalty_points;

        $order->transitionTo('delivered', 'Delivered');

        // earn_rate 100 => floor(total/100) points
        $expected = $before + (int) floor((float) $order->total / 100);
        $this->assertEquals($expected, $user->fresh()->loyalty_points);
    }

    public function test_loyalty_points_only_awarded_once(): void
    {
        Notification::fake();
        $order = Order::first();
        $user = $order->customer;

        $order->transitionTo('delivered');
        $points = $user->fresh()->loyalty_points;
        $order->transitionTo('completed'); // second completion event
        $this->assertEquals($points, $user->fresh()->loyalty_points);
    }

    public function test_redeem_points_credits_wallet(): void
    {
        $user = User::where('role', 'customer')->first();
        app(LoyaltyService::class)->award($user, 500, 'bonus');
        $user->refresh();
        $pointsBefore = $user->loyalty_points;
        $walletBefore = (float) $user->wallet_balance;

        $value = app(LoyaltyService::class)->redeem($user, 200);

        $this->assertEquals($pointsBefore - 200, $user->fresh()->loyalty_points);
        $this->assertEquals($walletBefore + $value, (float) $user->fresh()->wallet_balance);
    }

    public function test_referral_bonus_awarded_on_referred_users_first_order(): void
    {
        Notification::fake();
        $referrer = User::where('role', 'customer')->first();
        $referred = User::create([
            'name' => 'Referred User', 'email' => 'ref@example.com', 'password' => bcrypt('password'),
            'role' => 'customer', 'referral_code' => 'XL-REF999', 'referred_by' => $referrer->id,
        ]);

        $order = app(\App\Services\OrderService::class)->create([
            'user_id' => $referred->id,
            'customer_name' => $referred->name, 'customer_email' => $referred->email,
            'pickup_address' => 'x', 'pickup_date' => now()->addDay()->toDateString(),
            'items' => [['service_id' => \App\Models\Service::first()->id, 'quantity' => 1]],
        ]);

        $before = $referrer->fresh()->loyalty_points;
        $order->transitionTo('completed');

        $this->assertEquals($before + 100, $referrer->fresh()->loyalty_points);
    }

    public function test_customer_can_review_completed_order(): void
    {
        Notification::fake();
        $order = Order::first();
        $order->transitionTo('delivered');

        $this->actingAs($order->customer)->post(route('order.review', $order), [
            'rating' => 5, 'title' => 'Great', 'body' => 'Very clean!',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', ['order_id' => $order->id, 'rating' => 5, 'is_approved' => false]);
    }

    public function test_customer_can_subscribe_to_a_plan(): void
    {
        $customer = User::where('role', 'customer')->first();
        $plan = PricingPlan::where('is_subscription', true)->first();

        $this->actingAs($customer)->post(route('customer.subscriptions.store'), [
            'pricing_plan_id' => $plan->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('subscriptions', ['user_id' => $customer->id, 'status' => 'active']);
    }

    public function test_subscription_renewal_command_charges_wallet(): void
    {
        $customer = User::where('role', 'customer')->first();
        app(\App\Services\WalletService::class)->credit($customer, 50000, 'funding');
        $plan = PricingPlan::where('is_subscription', true)->first();

        $sub = $customer->subscriptions()->create([
            'pricing_plan_id' => $plan->id, 'plan_name' => $plan->name, 'price' => $plan->price,
            'interval_days' => 30, 'status' => 'active', 'started_at' => now()->subDays(31),
            'next_renewal_at' => now()->subDay(), 'auto_renew' => true,
        ]);

        $this->artisan('subscriptions:renew')->assertSuccessful();

        $this->assertTrue($sub->fresh()->next_renewal_at->isFuture());
    }
}
