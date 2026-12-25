<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $rider = auth()->user();
        abort_unless($rider->isRider() || $rider->isSuperAdmin(), 403);

        return view('rider.dashboard', [
            'assigned' => $rider->assignedOrders()->active()->latest()->get(),
            'completed' => $rider->assignedOrders()->whereIn('status', ['delivered', 'completed'])->count(),
            'profile' => $rider->riderProfile,
        ]);
    }

    public function show(Order $order)
    {
        abort_unless($order->rider_id === auth()->id() || auth()->user()->isSuperAdmin(), 403);

        $order->load('items', 'history');

        return view('rider.order-show', [
            'order' => $order,
            // Riders can move an order through pickup/delivery statuses.
            'statuses' => collect(config('xlaundry.order_statuses'))
                ->only(['rider_en_route', 'picked_up', 'received', 'out_for_delivery', 'delivered'])->all(),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->rider_id === auth()->id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['rider_en_route', 'picked_up', 'received', 'out_for_delivery', 'delivered'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $order->transitionTo($data['status'], $data['note'] ?? null, auth()->id());

        if ($data['status'] === 'delivered' && $order->rider->riderProfile) {
            $order->rider->riderProfile->increment('total_deliveries');
        }

        if ($order->customer) {
            $order->customer->notify(new OrderStatusChanged($order));
        }

        return back()->with('status', 'Order status updated.');
    }
}
