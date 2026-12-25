<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\PaymentService;
use App\Services\WalletService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query()->with('user', 'order')->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.payments.index', [
            'payments' => $query->paginate(20)->withQueryString(),
        ]);
    }

    /** Verify/confirm an offline (bank transfer / cash / POS) payment. */
    public function confirm(Payment $payment, PaymentService $service)
    {
        $service->confirmOffline($payment);

        return back()->with('success', 'Payment confirmed and applied.');
    }

    /** Manually adjust a customer's wallet (bonus, refund, correction). */
    public function adjustWallet(Request $request, WalletService $wallet)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:1'],
            'description' => ['nullable', 'string', 'max:190'],
        ]);

        $user = User::findOrFail($data['user_id']);

        try {
            $data['type'] === 'credit'
                ? $wallet->credit($user, (float) $data['amount'], 'bonus', $data['description'] ?? 'Admin credit')
                : $wallet->debit($user, (float) $data['amount'], 'adjustment', $data['description'] ?? 'Admin debit');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Wallet adjusted.');
    }
}
