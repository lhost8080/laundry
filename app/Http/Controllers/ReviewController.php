<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless(in_array($order->status, ['delivered', 'completed']), 422, 'You can only review completed orders.');
        abort_if($order->review()->exists(), 422, 'You already reviewed this order.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $order->review()->create([
            'user_id' => auth()->id(),
            'service_id' => optional($order->items->first())->service_id,
            'author_name' => auth()->user()->name,
            'rating' => $data['rating'],
            'title' => $data['title'] ?? null,
            'body' => $data['body'] ?? null,
            'is_approved' => false,
        ]);

        return back()->with('status', 'Thank you! Your review has been submitted for moderation.');
    }
}
