<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    /** Initialize payment for an order; returns a checkout URL or wallet result. */
    public function payOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'gateway' => ['required', Rule::in(['paystack', 'flutterwave', 'wallet'])],
        ]);

        if ($data['gateway'] === 'wallet') {
            try {
                $this->payments->payOrderFromWallet($order);
            } catch (\RuntimeException $e) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return response()->json(['message' => 'Paid from wallet.', 'payment_status' => 'paid']);
        }

        $payment = $this->payments->forOrder($order, $data['gateway']);
        $url = $this->payments->gateway($data['gateway'])->initialize($payment, url('/payment/callback'));

        return response()->json(['reference' => $payment->reference, 'checkout_url' => $url]);
    }

    /** Verify a payment by reference (call after returning from the gateway). */
    public function verify(Request $request, string $reference)
    {
        $payment = Payment::where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();
        $ok = $this->payments->complete($payment);

        return response()->json(['success' => $ok, 'status' => $payment->fresh()->status]);
    }

    public function wallet(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'balance' => (float) $user->wallet_balance,
            'transactions' => $user->walletTransactions()->latest()->limit(30)->get()
                ->map(fn ($t) => [
                    'type' => $t->type,
                    'amount' => (float) $t->amount,
                    'balance_after' => (float) $t->balance_after,
                    'reason' => $t->reason,
                    'description' => $t->description,
                    'at' => $t->created_at->toIso8601String(),
                ]),
        ]);
    }

    public function fundWallet(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'gateway' => ['required', Rule::in(['paystack', 'flutterwave'])],
        ]);

        $payment = $this->payments->forWalletFunding($request->user(), (float) $data['amount'], $data['gateway']);
        $url = $this->payments->gateway($data['gateway'])->initialize($payment, url('/payment/callback'));

        return response()->json(['reference' => $payment->reference, 'checkout_url' => $url]);
    }
}
