<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShopOrderController extends Controller
{
    public function index()
    {
        return view('admin.shop-orders.index', [
            'orders' => ShopOrder::latest()->paginate(20),
        ]);
    }

    public function show(ShopOrder $shopOrder)
    {
        return view('admin.shop-orders.show', ['order' => $shopOrder]);
    }

    public function updateStatus(Request $request, ShopOrder $shopOrder)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'refunded'])],
        ]);

        $shopOrder->update($data);

        return back()->with('success', 'Shop order updated.');
    }
}
