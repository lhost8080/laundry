@extends('layouts.app')

@section('title', 'My Orders - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="My Orders" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    <h3 class="mb-4">My Orders</h3>
                    @forelse ($orders as $order)
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-3">
                            <div>
                                <a href="{{ route('customer.orders.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                                <div class="text-muted small">{{ $order->created_at->format('d M Y') }} · {{ money($order->total) }}</div>
                            </div>
                            <span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span>
                        </div>
                    @empty
                        <div class="alert alert-info">You have no orders yet. <a href="{{ route('booking.create') }}">Schedule a pickup</a>.</div>
                    @endforelse
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
