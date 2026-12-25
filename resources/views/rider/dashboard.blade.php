@extends('layouts.app')
@section('title', 'Rider Dashboard - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Rider Dashboard" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <div class="row gy-4 mb-4">
                <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $assigned->count() }}</h2><p class="box-text">Active Assignments</p></div></div></div>
                <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $completed }}</h2><p class="box-text">Completed Deliveries</p></div></div></div>
                <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ optional($profile)->vehicle_type ?? '—' }}</h2><p class="box-text">Vehicle</p></div></div></div>
            </div>
            <h4 class="mb-3">Assigned Orders</h4>
            @forelse ($assigned as $order)
                <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                    <div>
                        <a href="{{ route('rider.orders.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                        <div class="small text-muted">{{ $order->customer_name }} · {{ $order->customer_phone }}</div>
                        <div class="small">Pickup: {{ $order->pickup_address }}</div>
                    </div>
                    <span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span>
                </div>
            @empty
                <div class="alert alert-info">No active assignments right now.</div>
            @endforelse
        </div>
    </section>
@endsection
