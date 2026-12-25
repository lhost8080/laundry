<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountPolishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function customer(): User
    {
        return User::where('role', 'customer')->first();
    }

    public function test_customer_updates_profile_and_avatar(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put(route('customer.profile.update'), [
            'name' => 'Updated Name',
            'phone' => '+2348099999999',
            'city' => 'Abuja',
            'avatar' => UploadedFile::fake()->image('me.jpg'),
        ])->assertRedirect();

        $user->refresh();
        $this->assertEquals('Updated Name', $user->name);
        $this->assertEquals('Abuja', $user->city);
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_customer_password_change_requires_current_password(): void
    {
        $user = $this->customer();
        $this->actingAs($user)->put(route('customer.password.update'), [
            'current_password' => 'wrong',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_customer_address_crud(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->post(route('customer.addresses.store'), [
            'address' => '3 Lekki Road', 'type' => 'both', 'city' => 'Lagos', 'is_default' => 1,
        ])->assertRedirect();

        $address = $user->addresses()->first();
        $this->assertNotNull($address);
        $this->assertTrue($address->is_default);

        $this->actingAs($user)->delete(route('customer.addresses.destroy', $address))->assertRedirect();
        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }

    public function test_customer_cannot_touch_another_users_address(): void
    {
        $a = $this->customer();
        $b = User::factory()->create(['role' => 'customer']);
        $addr = $b->addresses()->create(['address' => 'x', 'type' => 'both']);

        $this->actingAs($a)->delete(route('customer.addresses.destroy', $addr))->assertForbidden();
    }

    public function test_order_receipt_renders_for_owner(): void
    {
        $order = Order::first();
        $this->actingAs($order->customer)->get(route('order.receipt', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('RECEIPT');
    }

    public function test_order_receipt_forbidden_for_other_customer(): void
    {
        $order = Order::first();
        $other = User::factory()->create(['role' => 'customer']);
        $this->actingAs($other)->get(route('order.receipt', $order))->assertForbidden();
    }

    public function test_approved_review_shows_on_service_details(): void
    {
        $order = Order::first();
        $service = Service::find($order->items->first()->service_id) ?? Service::first();

        Review::create([
            'order_id' => $order->id, 'user_id' => $order->user_id, 'service_id' => $service->id,
            'author_name' => 'Ada O.', 'rating' => 5, 'title' => 'Spotless!',
            'body' => 'Best laundry in Lagos.', 'is_approved' => true,
        ]);

        $this->get(route('services.show', $service))->assertOk()->assertSee('Best laundry in Lagos.');
    }

    public function test_booking_form_lists_saved_addresses(): void
    {
        $user = $this->customer();
        $user->addresses()->create(['address' => '9 Ikoyi Crescent', 'type' => 'both', 'label' => 'Home']);

        $this->actingAs($user)->get(route('booking.create'))->assertOk()->assertSee('9 Ikoyi Crescent');
    }
}
