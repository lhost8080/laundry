<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OperationalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_booking_creates_an_order_and_prices_it(): void
    {
        $customer = User::where('role', 'customer')->first();
        $service = \App\Models\Service::first();

        $response = $this->actingAs($customer)->post('/booking', [
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '+2348011111111',
            'service_id' => $service->id,
            'quantity' => 2,
            'pickup_address' => '10 Test Street, Lagos',
            'pickup_date' => now()->addDay()->toDateString(),
            'is_express' => 1,
            'coupon_code' => 'WELCOME10',
        ]);

        $order = Order::where('user_id', $customer->id)->latest('id')->first();
        $response->assertRedirect(route('order.track', $order->order_number));

        // subtotal = price*2, plus pickup+delivery+express fees
        $expected = ($service->price * 2) + 500 + 500 + 1500;
        // WELCOME10 = 10% off subtotal
        $expected -= round($service->price * 2 * 0.10, 2);
        $this->assertEquals(round($expected, 2), (float) $order->total);
    }

    public function test_public_can_track_order(): void
    {
        $order = Order::first();
        $this->get(route('order.track', $order->order_number))->assertOk()->assertSee($order->order_number);
    }

    public function test_customer_sees_their_orders(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer)->get(route('customer.orders'))->assertOk();
    }

    public function test_admin_can_update_order_status(): void
    {
        Notification::fake();
        $admin = User::where('role', 'super_admin')->first();
        $order = Order::first();

        $this->actingAs($admin)->post(route('admin.orders.status', $order), [
            'status' => 'washing',
            'note' => 'In the wash',
        ])->assertRedirect();

        $this->assertEquals('washing', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', ['order_id' => $order->id, 'status' => 'washing']);
    }

    public function test_rider_can_access_portal_and_update_assigned_order(): void
    {
        $rider = User::where('role', 'rider')->first();
        $this->actingAs($rider)->get(route('rider.dashboard'))->assertOk();

        $order = Order::where('rider_id', $rider->id)->first();
        $this->assertNotNull($order, 'demo order should be assigned to rider');

        $this->actingAs($rider)->post(route('rider.orders.status', $order), ['status' => 'picked_up'])
            ->assertRedirect();
        $this->assertEquals('picked_up', $order->fresh()->status);
    }

    public function test_customer_cannot_access_rider_portal(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer)->get(route('rider.dashboard'))->assertForbidden();
    }

    public function test_api_customer_can_create_and_list_orders(): void
    {
        $customer = User::where('role', 'customer')->first();
        $service = \App\Models\Service::first();
        $token = $customer->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/v1/orders', [
                'service_id' => $service->id,
                'quantity' => 1,
                'pickup_address' => '1 API Road',
                'pickup_date' => now()->addDays(2)->toDateString(),
            ])->assertCreated()->assertJsonPath('data.status', 'pending');

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/orders')->assertOk()->assertJsonStructure(['data', 'meta']);
    }

    public function test_api_rider_lists_assigned_orders(): void
    {
        $rider = User::where('role', 'rider')->first();
        $token = $rider->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/rider/orders')->assertOk()->assertJsonStructure(['data']);
    }
}
