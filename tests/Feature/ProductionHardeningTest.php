<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\Payments\PaymentService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unconfigured_gateway_is_refused_in_production(): void
    {
        // No keys set => mock mode, which auto-approves. Must never run in prod.
        app()['env'] = 'production';

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('has no API keys configured');

        app(PaymentService::class)->gateway('paystack');
    }

    public function test_configured_gateway_is_allowed_in_production(): void
    {
        Setting::put('paystack_secret_key', 'sk_live_xxx', 'payments');
        app()['env'] = 'production';

        $gateway = app(PaymentService::class)->gateway('paystack');

        $this->assertFalse($gateway->isMock());
    }

    public function test_mock_gateway_still_works_locally(): void
    {
        // Local/dev keeps the mock so the flow is demoable without keys.
        $this->assertTrue(app(PaymentService::class)->gateway('paystack')->isMock());
    }

    public function test_production_check_command_flags_blockers(): void
    {
        // Local install has debug on, no gateway keys, log mailer => must fail.
        $this->artisan('xlaundry:production-check')->assertFailed();
    }

    public function test_production_seeder_creates_admin_without_default_password(): void
    {
        \App\Models\User::query()->delete();
        $ordersBefore = \App\Models\Order::count();

        $this->seed(\Database\Seeders\ProductionSeeder::class);

        $admin = \App\Models\User::where('role', 'super_admin')->first();
        $this->assertNotNull($admin);
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('password', $admin->password),
            'ProductionSeeder must never create an admin with the demo password');

        // It seeds scaffolding only — no demo orders/customers.
        $this->assertEquals($ordersBefore, \App\Models\Order::count(),
            'ProductionSeeder must not seed demo content');
        $this->assertEquals(0, \App\Models\User::where('role', 'customer')->count());
    }
}
