@extends('layouts.app')

@section('title', 'My Dashboard - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Customer Dashboard" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    <h3 class="mb-4">Welcome back, {{ $user->name }}!</h3>
                    <div class="row gy-4">
                        <div class="col-md-3 col-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $activeOrders }}</h2><p class="box-text">Active Orders</p></div></div></div>
                        <div class="col-md-3 col-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $totalOrders }}</h2><p class="box-text">Total Orders</p></div></div></div>
                        <div class="col-md-3 col-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ money($user->wallet_balance) }}</h2><p class="box-text">Wallet</p></div></div></div>
                        <div class="col-md-3 col-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $user->loyalty_points }}</h2><p class="box-text">Loyalty Points</p></div></div></div>
                    </div>
                    <div class="mt-4 mb-4">
                        <a href="{{ route('booking.create') }}" class="th-btn">Schedule a Pickup</a>
                        <a href="{{ route('services.index') }}" class="th-btn style3">Browse Services</a>
                    </div>
                    @if ($recentOrders->isNotEmpty())
                        <h5 class="mb-3">Recent Orders</h5>
                        @foreach ($recentOrders as $order)
                            <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                                <a href="{{ route('customer.orders.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                                <span>{{ money($order->total) }}</span>
                                <span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
