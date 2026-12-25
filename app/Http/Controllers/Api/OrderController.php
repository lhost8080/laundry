<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->latest()->paginate(15);

        return response()->json([
            'data' => $orders->map(fn ($o) => $this->summary($o)),
            'meta' => ['current_page' => $orders->currentPage(), 'last_page' => $orders->lastPage()],
        ]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return response()->json(['data' => $this->detail($order->load('items', 'history'))]);
    }

    public function store(Request $request, OrderService $orders)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'pickup_date' => ['required', 'date'],
            'pickup_time' => ['nullable', 'string', 'max:40'],
            'is_express' => ['nullable', 'boolean'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $order = $orders->create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'pickup_address' => $data['pickup_address'],
            'delivery_address' => $data['delivery_address'] ?? null,
            'pickup_date' => $data['pickup_date'],
            'pickup_time' => $data['pickup_time'] ?? null,
            'is_express' => $request->boolean('is_express'),
            'coupon_code' => $data['coupon_code'] ?? null,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'notes' => $data['notes'] ?? null,
            'source' => 'mobile',
            'items' => [['service_id' => $data['service_id'], 'quantity' => $data['quantity']]],
        ]);

        return response()->json(['data' => $this->detail($order->load('items', 'history'))], 201);
    }

    private function summary(Order $o): array
    {
        return [
            'order_number' => $o->order_number,
            'status' => $o->status,
            'status_label' => $o->statusLabel(),
            'total' => (float) $o->total,
            'payment_status' => $o->payment_status,
            'created_at' => $o->created_at->toIso8601String(),
        ];
    }

    private function detail(Order $o): array
    {
        return array_merge($this->summary($o), [
            'items' => $o->items->map(fn ($i) => ['name' => $i->name, 'quantity' => (float) $i->quantity, 'subtotal' => (float) $i->subtotal]),
            'pickup_address' => $o->pickup_address,
            'delivery_address' => $o->delivery_address,
            'subtotal' => (float) $o->subtotal,
            'pickup_fee' => (float) $o->pickup_fee,
            'delivery_fee' => (float) $o->delivery_fee,
            'express_fee' => (float) $o->express_fee,
            'discount' => (float) $o->discount,
            'history' => $o->history->map(fn ($h) => ['status' => $h->status, 'label' => $h->statusLabel(), 'at' => $h->created_at->toIso8601String()]),
        ]);
    }
}
