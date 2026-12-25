<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /** @return array<int, array<int, string>> */
    public static function publicRoutes(): array
    {
        return [
            ['/'],
            ['/about'],
            ['/services'],
            ['/pricing'],
            ['/team'],
            ['/gallery'],
            ['/faq'],
            ['/blog'],
            ['/contact'],
            ['/booking'],
            ['/login'],
            ['/register'],
        ];
    }

    #[DataProvider('publicRoutes')]
    public function test_public_pages_render(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_service_detail_renders(): void
    {
        $this->get('/services/dry-cleaning')->assertOk()->assertSee('Dry Cleaning');
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin(): void
    {
        $customer = User::where('role', 'customer')->first();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_super_admin_can_access_admin_dashboard(): void
    {
        $admin = User::where('role', 'super_admin')->first();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_shop_module_enabled_by_default(): void
    {
        // Shop ships enabled; module gating is covered in ShopReportTest.
        $this->get('/shop')->assertOk();
    }

    public function test_api_home_returns_content(): void
    {
        $this->getJson('/api/v1/home')
            ->assertOk()
            ->assertJsonStructure(['sliders', 'featured_services', 'testimonials', 'pricing_plans', 'latest_posts']);
    }

    public function test_api_login_returns_token(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@xlaundry.com',
            'password' => 'password',
        ])->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'email', 'role']]);
    }

    public function test_api_orders_require_auth(): void
    {
        $this->postJson('/api/v1/orders', [
            'pickup_address' => '5 Marina',
            'pickup_date' => '2026-08-01',
        ])->assertUnauthorized();
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Hello there',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    }
}
