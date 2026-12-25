<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_web_login_locks_out_after_repeated_failures(): void
    {
        // Five wrong attempts are allowed (each just fails auth)...
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'customer@xlaundry.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        // ...the sixth is throttled with a lockout message.
        $response = $this->post('/login', ['email' => 'customer@xlaundry.com', 'password' => 'wrong']);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
    }

    public function test_successful_login_still_works_within_limit(): void
    {
        $this->post('/login', ['email' => 'customer@xlaundry.com', 'password' => 'password'])
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_api_login_is_throttled(): void
    {
        $status = 200;
        for ($i = 0; $i < 12; $i++) {
            $status = $this->postJson('/api/v1/auth/login', [
                'email' => 'customer@xlaundry.com', 'password' => 'wrong',
            ])->getStatusCode();
            if ($status === 429) {
                break;
            }
        }

        $this->assertEquals(429, $status, 'API login should be rate limited after 10 attempts/min');
    }
}
