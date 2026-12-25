<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\PaymentService;
use App\Services\WalletService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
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

    private function order(): Order
    {
        return Order::first();
    }

    public function test_wallet_credit_and_debit_updates_balance(): void
    {
        $user = $this->customer();
        $wallet = app(WalletService::class);
        $start = (float) $user->wallet_balance;

        $wallet->credit($user, 2000, 'funding', 'Test funding');
        $this->assertEquals($start + 2000, (float) $user->fresh()->wallet_balance);

        $wallet->debit($user, 500, 'order_payment', 'Test debit');
        $this->assertEquals($start + 1500, (float) $user->fresh()->wallet_balance);
    }

    public function test_wallet_debit_fails_when_insufficient(): void
    {
        $this->expectException(\RuntimeException::class);
        app(WalletService::class)->debit($this->customer(), 9_999_999, 'order_payment');
    }

    public function test_pay_order_from_wallet(): void
    {
        $order = $this->order();
        $user = $order->customer;
        app(WalletService::class)->credit($user, (float) $order->total + 1000, 'funding');

        app(PaymentService::class)->payOrderFromWallet($order);

        $this->assertEquals('paid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'gateway' => 'wallet', 'status' => 'success']);
    }

    public function test_mock_gateway_completes_order_payment(): void
    {
        $order = $this->order();
        $service = app(PaymentService::class);
        $payment = $service->forOrder($order, 'paystack');

        // No keys configured => mock mode => verify() returns true.
        $this->assertTrue($service->gateway('paystack')->isMock());
        $this->assertTrue($service->complete($payment));
        $this->assertEquals('paid', $order->fresh()->payment_status);
    }

    public function test_mock_gateway_funds_wallet(): void
    {
        $user = $this->customer();
        $start = (float) $user->wallet_balance;
        $service = app(PaymentService::class);

        $payment = $service->forWalletFunding($user, 3000, 'flutterwave');
        $service->complete($payment);

        $this->assertEquals($start + 3000, (float) $user->fresh()->wallet_balance);
    }

    public function test_web_pay_flow_redirects_and_callback_marks_paid(): void
    {
        $order = $this->order();
        $user = $order->customer;

        // Choosing paystack (mock) redirects to the callback URL.
        $resp = $this->actingAs($user)->post(route('order.pay.process', $order), ['gateway' => 'paystack']);
        $resp->assertRedirect();
        $this->assertStringContainsString('/payment/callback', $resp->headers->get('Location'));

        $payment = Payment::where('order_id', $order->id)->latest('id')->first();
        $this->actingAs($user)->get(route('payment.callback', ['reference' => $payment->reference]))
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertEquals('paid', $order->fresh()->payment_status);
    }

    public function test_admin_confirms_offline_payment(): void
    {
        $admin = User::where('role', 'super_admin')->first();
        $order = $this->order();
        $payment = Payment::create([
            'user_id' => $order->user_id, 'order_id' => $order->id, 'purpose' => 'order',
            'gateway' => 'bank_transfer', 'amount' => $order->total, 'status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('admin.payments.confirm', $payment))->assertRedirect();

        $this->assertEquals('success', $payment->fresh()->status);
        $this->assertEquals('paid', $order->fresh()->payment_status);
    }

    public function test_api_wallet_balance_endpoint(): void
    {
        $user = $this->customer();
        $token = $user->createToken('t')->plainTextToken;

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/wallet')->assertOk()->assertJsonStructure(['balance', 'transactions']);
    }
}
