<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RiderController extends Controller
{
    public function orders(Request $request)
    {
        abort_unless($request->user()->isRider(), 403);

        $orders = $request->user()->assignedOrders()->active()->latest()->get();

        return response()->json([
            'data' => $orders->map(fn ($o) => [
                'order_number' => $o->order_number,
                'status' => $o->status,
                'status_label' => $o->statusLabel(),
                'customer_name' => $o->customer_name,
                'customer_phone' => $o->customer_phone,
                'pickup_address' => $o->pickup_address,
                'delivery_address' => $o->delivery_address,
                'total' => (float) $o->total,
                'payment_status' => $o->payment_status,
            ]),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($request->user()->isRider() && $order->rider_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['rider_en_route', 'picked_up', 'received', 'out_for_delivery', 'delivered'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $order->transitionTo($data['status'], $data['note'] ?? null, $request->user()->id);

        if ($order->customer) {
            $order->customer->notify(new OrderStatusChanged($order));
        }

        return response()->json(['message' => 'Status updated.', 'status' => $order->status]);
    }
}
