<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\WalletService;

class PaymentService
{
    public function __construct(private WalletService $wallet)
    {
    }

    public function gateway(string $name): PaymentGateway
    {
        $gateway = match ($name) {
            'flutterwave' => new FlutterwaveGateway(),
            default => new PaystackGateway(),
        };

        // Dev-mock mode auto-approves payments — never let that happen in
        // production. Fail loudly instead of marking orders paid for free.
        if ($gateway->isMock() && app()->environment('production')) {
            throw new \RuntimeException(
                "Payment gateway [{$name}] has no API keys configured. "
                .'Set live credentials in Admin → Settings before accepting payments.'
            );
        }

        return $gateway;
    }

    /** Create a pending payment for an order. */
    public function forOrder(Order $order, string $gateway): Payment
    {
        return Payment::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'purpose' => 'order',
            'gateway' => $gateway,
            'amount' => $order->total,
        ]);
    }

    /** Create a pending payment to fund a wallet. */
    public function forWalletFunding(User $user, float $amount, string $gateway): Payment
    {
        return Payment::create([
            'user_id' => $user->id,
            'purpose' => 'wallet_funding',
            'gateway' => $gateway,
            'amount' => $amount,
        ]);
    }

    /** Verify a payment and apply its side-effects. Idempotent. */
    public function complete(Payment $payment): bool
    {
        if ($payment->isSuccessful()) {
            return true;
        }

        $success = $this->gateway($payment->gateway)->verify($payment);

        if (! $success) {
            $payment->update(['status' => 'failed']);

            return false;
        }

        $this->markSuccessful($payment);

        return true;
    }

    /** Admin confirmation of an offline payment (bank transfer / cash / POS). */
    public function confirmOffline(Payment $payment): void
    {
        if (! $payment->isSuccessful()) {
            $this->markSuccessful($payment);
        }
    }

    private function markSuccessful(Payment $payment): void
    {
        $payment->update(['status' => 'success', 'paid_at' => now()]);
        $this->applyEffect($payment);
    }

    private function applyEffect(Payment $payment): void
    {
        if ($payment->purpose === 'wallet_funding' && $payment->user) {
            $this->wallet->credit($payment->user, (float) $payment->amount, 'funding', 'Wallet funding', $payment);

            return;
        }

        if ($payment->purpose === 'order' && $payment->order) {
            $payment->order->update(['payment_status' => 'paid']);
        }
    }

    /** Pay an order directly from the customer's wallet. */
    public function payOrderFromWallet(Order $order): Payment
    {
        $this->wallet->debit($order->customer, (float) $order->total, 'order_payment', "Payment for order {$order->order_number}", $order);

        $payment = Payment::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'purpose' => 'order',
            'gateway' => 'wallet',
            'amount' => $order->total,
            'status' => 'success',
            'paid_at' => now(),
        ]);

        $order->update(['payment_status' => 'paid', 'payment_method' => 'wallet']);

        return $payment;
    }
}
