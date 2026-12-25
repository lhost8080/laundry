<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    /**
     * Paystack webhook. Verified via HMAC-SHA512 of the raw body with the
     * secret key (sent in the x-paystack-signature header).
     */
    public function paystack(Request $request)
    {
        $secret = setting('paystack_secret_key') ?: config('xlaundry.payments.paystack.secret_key');

        if (blank($secret)) {
            return response()->json(['message' => 'Gateway not configured'], 400);
        }

        $signature = $request->header('x-paystack-signature');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        if (! $signature || ! hash_equals($expected, $signature)) {
            Log::warning('Paystack webhook signature mismatch');

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $event = $request->input('event');
        $reference = $request->input('data.reference');

        if ($event === 'charge.success' && $reference) {
            $this->settle($reference);
        }

        return response()->json(['message' => 'ok']);
    }

    /**
     * Flutterwave webhook. Verified via the secret hash you configure in the
     * Flutterwave dashboard, sent back in the verif-hash header.
     */
    public function flutterwave(Request $request)
    {
        $hash = setting('flutterwave_webhook_hash');

        if (blank($hash)) {
            return response()->json(['message' => 'Gateway not configured'], 400);
        }

        if (! hash_equals($hash, (string) $request->header('verif-hash'))) {
            Log::warning('Flutterwave webhook hash mismatch');

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $status = $request->input('data.status');
        $reference = $request->input('data.tx_ref');

        if (in_array($status, ['successful', 'completed'], true) && $reference) {
            $this->settle($reference);
        }

        return response()->json(['message' => 'ok']);
    }

    /** Idempotently complete a payment by reference. */
    private function settle(string $reference): void
    {
        $payment = Payment::where('reference', $reference)->first();

        if ($payment && ! $payment->isSuccessful()) {
            $this->payments->complete($payment);
        }
    }
}
