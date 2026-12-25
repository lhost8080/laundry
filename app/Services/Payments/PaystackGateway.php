<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class PaystackGateway implements PaymentGateway
{
    private ?string $secret;

    public function __construct()
    {
        $this->secret = setting('paystack_secret_key') ?: config('xlaundry.payments.paystack.secret_key');
    }

    public function isMock(): bool
    {
        return blank($this->secret);
    }

    public function initialize(Payment $payment, string $callbackUrl): string
    {
        // Dev-mock: skip the real gateway and auto-complete via the callback.
        if ($this->isMock()) {
            return $callbackUrl.'?reference='.$payment->reference.'&mock=1';
        }

        $response = Http::withToken($this->secret)
            ->acceptJson()
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $payment->user?->email ?? setting('contact_email', 'hello@xlaundry.com'),
                'amount' => (int) round($payment->amount * 100), // kobo
                'reference' => $payment->reference,
                'currency' => $payment->currency,
                'callback_url' => $callbackUrl,
            ]);

        $data = $response->json('data') ?? [];
        $payment->update(['meta' => array_merge($payment->meta ?? [], ['init' => $data])]);

        return $data['authorization_url'] ?? $callbackUrl.'?reference='.$payment->reference.'&failed=1';
    }

    public function verify(Payment $payment): bool
    {
        if ($this->isMock()) {
            return true; // dev-mock always succeeds
        }

        $response = Http::withToken($this->secret)->acceptJson()
            ->get('https://api.paystack.co/transaction/verify/'.$payment->reference);

        $data = $response->json('data') ?? [];
        $payment->update([
            'gateway_reference' => $data['reference'] ?? null,
            'meta' => array_merge($payment->meta ?? [], ['verify' => $data]),
        ]);

        return ($data['status'] ?? null) === 'success';
    }
}
