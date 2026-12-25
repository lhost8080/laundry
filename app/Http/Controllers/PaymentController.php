<?php

namespace App\Http\Controllers;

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

    /** Payment method selection page for an order. */
    public function pay(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.orders.show', $order)->with('status', 'This order is already paid.');
        }

        return view('pages.pay', ['order' => $order]);
    }

    public function process(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $data = $request->validate([
            'gateway' => ['required', Rule::in(['paystack', 'flutterwave', 'wallet', 'bank_transfer', 'cash'])],
        ]);
        $gateway = $data['gateway'];

        // Wallet: settle immediately.
        if ($gateway === 'wallet') {
            try {
                $this->payments->payOrderFromWallet($order);
            } catch (\RuntimeException $e) {
                return back()->with('error', $e->getMessage());
            }

            return redirect()->route('customer.orders.show', $order)->with('status', 'Paid from wallet successfully.');
        }

        // Offline methods: record intent; admin verifies later.
        if (in_array($gateway, ['bank_transfer', 'cash'])) {
            Payment::create([
                'user_id' => $order->user_id, 'order_id' => $order->id, 'purpose' => 'order',
                'gateway' => $gateway, 'amount' => $order->total, 'status' => 'pending',
            ]);
            $order->update(['payment_method' => $gateway]);

            return redirect()->route('customer.orders.show', $order)
                ->with('status', 'Payment instructions recorded. Your payment will be confirmed by our team.');
        }

        // Online gateway: initialize and redirect.
        $payment = $this->payments->forOrder($order, $gateway);
        $url = $this->payments->gateway($gateway)->initialize($payment, route('payment.callback'));

        return redirect()->away($url);
    }

    /** Gateway callback / return URL. */
    public function callback(Request $request)
    {
        $reference = $request->query('reference') ?? $request->query('tx_ref');
        $payment = Payment::where('reference', $reference)->first();

        if (! $payment) {
            return redirect()->route('home')->with('error', 'Payment reference not found.');
        }

        $ok = $this->payments->complete($payment);

        if ($payment->purpose === 'wallet_funding') {
            return redirect()->route('customer.wallet')
                ->with($ok ? 'status' : 'error', $ok ? 'Wallet funded successfully.' : 'Payment could not be verified.');
        }

        return redirect()->route('customer.orders.show', $payment->order)
            ->with($ok ? 'status' : 'error', $ok ? 'Payment successful!' : 'Payment could not be verified.');
    }
}
