<?php

namespace App\Http\Controllers;

use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WalletController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
        abort_unless(module_enabled('wallet'), 404);
    }

    public function index()
    {
        $user = auth()->user();

        return view('customer.wallet', [
            'user' => $user,
            'transactions' => $user->walletTransactions()->latest()->paginate(15),
        ]);
    }

    public function fund(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'gateway' => ['required', Rule::in(['paystack', 'flutterwave'])],
        ]);

        $payment = $this->payments->forWalletFunding(auth()->user(), (float) $data['amount'], $data['gateway']);
        $url = $this->payments->gateway($data['gateway'])->initialize($payment, route('payment.callback'));

        return redirect()->away($url);
    }
}
