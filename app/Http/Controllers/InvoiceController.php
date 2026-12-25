<?php

namespace App\Http\Controllers;

use App\Models\Order;

class InvoiceController extends Controller
{
    /**
     * Render a print-optimized receipt/invoice for an order (owner or staff).
     * The page auto-opens the browser print dialog so it can be saved as PDF —
     * dependency-free and safe on shared hosting.
     */
    public function order(Order $order)
    {
        $user = auth()->user();
        abort_unless($user && ($order->user_id === $user->id || $user->isStaff()), 403);

        $order->load('items', 'branch');

        return view('receipts.order', [
            'order' => $order,
            'siteName' => setting('site_name', 'X-Laundry'),
            'contactEmail' => setting('contact_email', 'hello@xlaundry.com'),
            'contactPhone' => setting('contact_phone', ''),
            'address' => setting('contact_address', ''),
            'autoprint' => request()->boolean('print'),
        ]);
    }
}
