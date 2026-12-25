<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_shop_listing_and_product_page_render(): void
    {
        $this->get(route('shop.index'))->assertOk();
        $product = Product::first();
        $this->get(route('shop.show', $product))->assertOk()->assertSee($product->name);
    }

    public function test_add_to_cart_and_view(): void
    {
        $product = Product::first();
        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->get(route('cart'))->assertOk()->assertSee($product->name);
    }

    public function test_checkout_places_order_and_decrements_stock(): void
    {
        $product = Product::where('stock', '>', 5)->first();
        $startStock = $product->stock;

        $this->post(route('cart.add', $product), ['quantity' => 3]);
        $this->post(route('checkout.place'), [
            'name' => 'Buyer', 'email' => 'buyer@example.com', 'phone' => '+2348000000000',
            'shipping_address' => '1 Shop Street, Lagos',
        ])->assertRedirect();

        $this->assertDatabaseHas('shop_orders', ['customer_email' => 'buyer@example.com']);
        $this->assertEquals($startStock - 3, $product->fresh()->stock);
    }

    public function test_shop_disabled_returns_404(): void
    {
        \App\Models\Module::where('key', 'shop')->update(['is_enabled' => false]);
        \App\Models\Module::flush();
        $this->get(route('shop.index'))->assertNotFound();
    }

    public function test_admin_inventory_adjust_creates_movement(): void
    {
        $admin = User::where('role', 'super_admin')->first();
        $item = InventoryItem::first();
        $start = (float) $item->quantity;

        $this->actingAs($admin)->post(route('admin.inventory.adjust', $item->id), [
            'type' => 'in', 'quantity' => 25, 'reason' => 'Restock',
        ])->assertRedirect();

        $this->assertEquals($start + 25, (float) $item->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', ['inventory_item_id' => $item->id, 'type' => 'in']);
    }

    public function test_admin_reports_render_and_export(): void
    {
        $admin = User::where('role', 'super_admin')->first();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Reports');
        $this->actingAs($admin)->get(route('admin.reports.orders.csv'))
            ->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_create_lead(): void
    {
        $admin = User::where('role', 'super_admin')->first();
        $this->actingAs($admin)->post(route('admin.leads.store'), [
            'name' => 'New Lead', 'phone' => '+2348000000000', 'source' => 'website', 'status' => 'new',
        ])->assertRedirect();
        $this->assertDatabaseHas('leads', ['name' => 'New Lead']);
    }
}
