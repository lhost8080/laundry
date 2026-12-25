<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ]);

        Subscriber::firstOrCreate(['email' => $data['email']], ['is_active' => true]);

        return back()->with('subscribed', 'You have been subscribed to our newsletter!');
    }
}
