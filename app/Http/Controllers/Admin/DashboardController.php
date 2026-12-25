<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Post;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Total Orders', 'value' => Order::count(), 'icon' => 'fa-box', 'color' => '#0d6efd'],
                ['label' => 'Active Orders', 'value' => Order::active()->count(), 'icon' => 'fa-truck-fast', 'color' => '#0dcaf0'],
                ['label' => 'Revenue (paid)', 'value' => money(Order::where('payment_status', 'paid')->sum('total')), 'icon' => 'fa-naira-sign', 'color' => '#198754'],
                ['label' => 'Customers', 'value' => User::where('role', 'customer')->count(), 'icon' => 'fa-users', 'color' => '#20c997'],
                ['label' => 'Services', 'value' => Service::count(), 'icon' => 'fa-shirt', 'color' => '#6610f2'],
                ['label' => 'Low Stock Items', 'value' => InventoryItem::lowStock()->count(), 'icon' => 'fa-triangle-exclamation', 'color' => '#fd7e14'],
                ['label' => 'Unread Messages', 'value' => ContactMessage::where('is_read', false)->count(), 'icon' => 'fa-envelope', 'color' => '#dc3545'],
                ['label' => 'Staff', 'value' => User::whereIn('role', User::STAFF_ROLES)->count(), 'icon' => 'fa-user-shield', 'color' => '#d63384'],
            ],
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }
}
