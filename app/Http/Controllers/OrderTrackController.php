<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackController extends Controller
{
    public function form(Request $request)
    {
        // Allow /track?order_number=XL...
        if ($number = $request->query('order_number')) {
            return redirect()->route('order.track', $number);
        }

        return view('pages.track', ['order' => null]);
    }

    public function show(Order $order)
    {
        $order->load('items', 'history.changedBy', 'rider');

        return view('pages.track', [
            'order' => $order,
            'statuses' => config('xlaundry.order_statuses'),
        ]);
    }
}
