<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\OrderService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        abort_unless(module_enabled('booking'), 404);
    }

    public function create()
    {
        return view('pages.booking', [
            'services' => Service::active()->ordered()->get(),
            'addresses' => auth()->check() ? auth()->user()->addresses()->get() : collect(),
        ]);
    }

    public function store(Request $request, OrderService $orders)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'pickup_date' => ['required', 'date'],
            'pickup_time' => ['nullable', 'string', 'max:40'],
            'delivery_date' => ['nullable', 'date'],
            'is_express' => ['nullable', 'boolean'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = $orders->create([
            'user_id' => auth()->id(),
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'],
            'pickup_address' => $data['pickup_address'],
            'delivery_address' => $data['delivery_address'] ?? null,
            'pickup_date' => $data['pickup_date'],
            'pickup_time' => $data['pickup_time'] ?? null,
            'delivery_date' => $data['delivery_date'] ?? null,
            'is_express' => $request->boolean('is_express'),
            'coupon_code' => $data['coupon_code'] ?? null,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'notes' => $data['notes'] ?? null,
            'source' => 'web',
            'items' => [['service_id' => $data['service_id'], 'quantity' => $data['quantity']]],
        ]);

        return redirect()->route('order.track', $order->order_number)
            ->with('status', "Booking confirmed! Your order number is {$order->order_number}.");
    }
}
