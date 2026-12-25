<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with('customer', 'rider')->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->query('q')) {
            $query->where(fn ($q) => $q->where('order_number', 'like', "%$search%")
                ->orWhere('customer_name', 'like', "%$search%")
                ->orWhere('customer_phone', 'like', "%$search%"));
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'statuses' => config('xlaundry.order_statuses'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load('items', 'history.changedBy', 'rider', 'customer');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => config('xlaundry.order_statuses'),
            'riders' => User::where('role', 'rider')->where('is_active', true)->get(),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('xlaundry.order_statuses')))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $order->transitionTo($data['status'], $data['note'] ?? null, auth()->id());
        $this->notifyCustomer($order);

        return back()->with('success', 'Order status updated to '.$order->statusLabel().'.');
    }

    public function assignRider(Request $request, Order $order)
    {
        $data = $request->validate([
            'rider_id' => ['required', 'exists:users,id'],
        ]);

        $order->update(['rider_id' => $data['rider_id']]);
        if (in_array($order->status, ['pending', 'pickup_scheduled'])) {
            $order->transitionTo('rider_assigned', 'Rider assigned', auth()->id());
        }
        $this->notifyCustomer($order);

        return back()->with('success', 'Rider assigned.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'partial', 'refunded'])],
        ]);

        $order->update($data);

        return back()->with('success', 'Payment status updated.');
    }

    protected function notifyCustomer(Order $order): void
    {
        if ($order->customer) {
            $order->customer->notify(new OrderStatusChanged($order));
        }
    }
}
