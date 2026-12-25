@extends('admin.layouts.app')
@section('title', 'Shop Orders')
@section('page_title', 'Shop Orders')
@section('content')
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td><a href="{{ route('admin.shop-orders.show', $o) }}">{{ $o->order_number }}</a></td>
                    <td>{{ $o->customer_name }}</td>
                    <td>{{ money($o->total) }}</td>
                    <td><span class="badge bg-info">{{ ucfirst($o->status) }}</span></td>
                    <td><span class="badge bg-{{ $o->payment_status==='paid'?'success':'secondary' }}">{{ ucfirst($o->payment_status) }}</span></td>
                    <td><a href="{{ route('admin.shop-orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No shop orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
