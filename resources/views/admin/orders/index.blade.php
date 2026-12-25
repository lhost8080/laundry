@extends('admin.layouts.app')
@section('title', 'Orders')
@section('page_title', 'Orders')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search #, name, phone...">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach ($statuses as $key => $meta)<option value="{{ $key }}" @selected(request('status')==$key)>{{ $meta['label'] }}</option>@endforeach
        </select>
        <button class="btn btn-sm btn-secondary">Filter</button>
    </form>
</div>
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}"><strong>#{{ $order->order_number }}</strong></a></td>
                    <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_phone }}</small></td>
                    <td>{{ money($order->total) }}</td>
                    <td><span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'secondary' }}">{{ ucfirst($order->payment_status) }}</span></td>
                    <td><span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span></td>
                    <td><small>{{ $order->created_at->format('d M Y') }}</small></td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Manage</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
