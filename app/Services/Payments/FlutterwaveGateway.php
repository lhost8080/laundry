<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class FlutterwaveGateway implements PaymentGateway
{
    private ?string $secret;

    public function __construct()
    {
        $this->secret = setting('flutterwave_secret_key') ?: config('xlaundry.payments.flutterwave.secret_key');
    }

    public function isMock(): bool
    {
        return blank($this->secret);
    }

    public function initialize(Payment $payment, string $callbackUrl): string
    {
        if ($this->isMock()) {
            return $callbackUrl.'?reference='.$payment->reference.'&mock=1';
        }

        $response = Http::withToken($this->secret)->acceptJson()
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $payment->reference,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'redirect_url' => $callbackUrl,
                'customer' => [
                    'email' => $payment->user?->email ?? setting('contact_email', 'hello@xlaundry.com'),
                    'name' => $payment->user?->name,
                ],
            ]);

        $data = $response->json('data') ?? [];
        $payment->update(['meta' => array_merge($payment->meta ?? [], ['init' => $data])]);

        return $data['link'] ?? $callbackUrl.'?reference='.$payment->reference.'&failed=1';
    }

    public function verify(Payment $payment): bool
    {
        if ($this->isMock()) {
            return true;
        }

        $response = Http::withToken($this->secret)->acceptJson()
            ->get('https://api.flutterwave.com/v3/transactions/verify_by_reference', ['tx_ref' => $payment->reference]);

        $data = $response->json('data') ?? [];
        $payment->update([
            'gateway_reference' => $data['id'] ?? null,
            'meta' => array_merge($payment->meta ?? [], ['verify' => $data]),
        ]);

        return ($data['status'] ?? null) === 'successful'
            && (float) ($data['amount'] ?? 0) >= (float) $payment->amount;
    }
}
