<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'user' => $user,
            'activeOrders' => $user->orders()->active()->count(),
            'totalOrders' => $user->orders()->count(),
            'recentOrders' => $user->orders()->latest()->limit(5)->get(),
        ]);
    }

    public function orders()
    {
        return view('customer.orders', [
            'user' => auth()->user(),
            'orders' => auth()->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function showOrder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items', 'history.changedBy', 'rider');

        return view('customer.order-show', [
            'order' => $order,
            'statuses' => config('xlaundry.order_statuses'),
        ]);
    }

    public function profile()
    {
        return view('customer.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'assets/')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $request->user()->update(['password' => \Illuminate\Support\Facades\Hash::make($request->password)]);

        return back()->with('status', 'Password changed successfully.');
    }
}
