<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function pendingOrderPayment(string $gateway): Payment
    {
        $order = Order::first();

        return Payment::create([
            'user_id' => $order->user_id, 'order_id' => $order->id, 'purpose' => 'order',
            'gateway' => $gateway, 'amount' => $order->total, 'status' => 'pending',
        ]);
    }

    public function test_paystack_webhook_with_valid_signature_completes_payment(): void
    {
        Setting::put('paystack_secret_key', 'sk_test_secret', 'payments');
        Http::fake(['api.paystack.co/*' => Http::response(['data' => ['status' => 'success', 'reference' => 'x']], 200)]);

        $payment = $this->pendingOrderPayment('paystack');
        $payload = ['event' => 'charge.success', 'data' => ['reference' => $payment->reference]];
        $body = json_encode($payload);
        $signature = hash_hmac('sha512', $body, 'sk_test_secret');

        $this->call('POST', '/api/v1/webhooks/paystack', [], [], [],
            ['HTTP_X-PAYSTACK-SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'], $body)
            ->assertOk();

        $this->assertEquals('success', $payment->fresh()->status);
        $this->assertEquals('paid', $payment->order->fresh()->payment_status);
    }

    public function test_paystack_webhook_rejects_bad_signature(): void
    {
        Setting::put('paystack_secret_key', 'sk_test_secret', 'payments');
        $payment = $this->pendingOrderPayment('paystack');
        $body = json_encode(['event' => 'charge.success', 'data' => ['reference' => $payment->reference]]);

        $this->call('POST', '/api/v1/webhooks/paystack', [], [], [],
            ['HTTP_X-PAYSTACK-SIGNATURE' => 'deadbeef', 'CONTENT_TYPE' => 'application/json'], $body)
            ->assertStatus(401);

        $this->assertEquals('pending', $payment->fresh()->status);
    }

    public function test_flutterwave_webhook_with_valid_hash_completes_payment(): void
    {
        Setting::put('flutterwave_secret_key', 'FLWSECK_TEST', 'payments');
        Setting::put('flutterwave_webhook_hash', 'my-secret-hash', 'payments');
        Http::fake(['api.flutterwave.com/*' => Http::response(['data' => ['status' => 'successful', 'amount' => 999999, 'id' => 1]], 200)]);

        $payment = $this->pendingOrderPayment('flutterwave');
        $payload = ['event' => 'charge.completed', 'data' => ['status' => 'successful', 'tx_ref' => $payment->reference]];

        $this->call('POST', '/api/v1/webhooks/flutterwave', [], [], [],
            ['HTTP_VERIF-HASH' => 'my-secret-hash', 'CONTENT_TYPE' => 'application/json'], json_encode($payload))
            ->assertOk();

        $this->assertEquals('success', $payment->fresh()->status);
    }

    public function test_flutterwave_webhook_rejects_bad_hash(): void
    {
        Setting::put('flutterwave_webhook_hash', 'my-secret-hash', 'payments');
        $payment = $this->pendingOrderPayment('flutterwave');

        $this->call('POST', '/api/v1/webhooks/flutterwave', [], [], [],
            ['HTTP_VERIF-HASH' => 'wrong', 'CONTENT_TYPE' => 'application/json'],
            json_encode(['data' => ['status' => 'successful', 'tx_ref' => $payment->reference]]))
            ->assertStatus(401);

        $this->assertEquals('pending', $payment->fresh()->status);
    }

    public function test_webhook_is_idempotent_for_wallet_funding(): void
    {
        Setting::put('paystack_secret_key', 'sk_test_secret', 'payments');
        Http::fake(['api.paystack.co/*' => Http::response(['data' => ['status' => 'success']], 200)]);

        $user = \App\Models\User::where('role', 'customer')->first();
        $startBalance = (float) $user->wallet_balance;
        $payment = Payment::create([
            'user_id' => $user->id, 'purpose' => 'wallet_funding', 'gateway' => 'paystack',
            'amount' => 5000, 'status' => 'pending',
        ]);

        $body = json_encode(['event' => 'charge.success', 'data' => ['reference' => $payment->reference]]);
        $sig = hash_hmac('sha512', $body, 'sk_test_secret');
        $headers = ['HTTP_X-PAYSTACK-SIGNATURE' => $sig, 'CONTENT_TYPE' => 'application/json'];

        // Fire the same webhook twice.
        $this->call('POST', '/api/v1/webhooks/paystack', [], [], [], $headers, $body)->assertOk();
        $this->call('POST', '/api/v1/webhooks/paystack', [], [], [], $headers, $body)->assertOk();

        // Wallet credited exactly once.
        $this->assertEquals($startBalance + 5000, (float) $user->fresh()->wallet_balance);
    }
}
