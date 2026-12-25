@extends('admin.layouts.app')
@section('title', 'Order '.$order->order_number)
@section('page_title', 'Order #'.$order->order_number)
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="xl-card mb-3">
            <h5>Items</h5>
            <table class="table">
                <tbody>
                @foreach ($order->items as $item)
                    <tr><td>{{ $item->name }} <small class="text-muted">× {{ rtrim(rtrim($item->quantity,'0'),'.') }} {{ $item->unit }}</small></td><td class="text-end">{{ money($item->subtotal) }}</td></tr>
                @endforeach
                <tr><td>Subtotal</td><td class="text-end">{{ money($order->subtotal) }}</td></tr>
                <tr><td>Pickup / Delivery / Express</td><td class="text-end">{{ money($order->pickup_fee + $order->delivery_fee + $order->express_fee) }}</td></tr>
                @if($order->discount)<tr><td>Discount</td><td class="text-end text-success">−{{ money($order->discount) }}</td></tr>@endif
                <tr class="fw-bold"><td>Total</td><td class="text-end">{{ money($order->total) }}</td></tr>
                </tbody>
            </table>
            <hr>
            <div class="row small">
                <div class="col-md-6"><strong>Customer</strong><br>{{ $order->customer_name }}<br>{{ $order->customer_phone }}<br>{{ $order->customer_email }}</div>
                <div class="col-md-6"><strong>Pickup</strong><br>{{ $order->pickup_address }}<br>{{ optional($order->pickup_date)->format('d M Y') }} {{ $order->pickup_time }}</div>
                <div class="col-md-6 mt-2"><strong>Delivery</strong><br>{{ $order->delivery_address }}</div>
                <div class="col-md-6 mt-2"><strong>Notes</strong><br>{{ $order->notes ?: '—' }}</div>
            </div>
        </div>
        <div class="xl-card">
            <h5>Status History</h5>
            <ul class="list-unstyled mb-0">
                @foreach ($order->history as $h)
                    <li class="mb-2"><span class="badge bg-{{ config('xlaundry.order_statuses.'.$h->status.'.color','secondary') }}">{{ $h->statusLabel() }}</span>
                        <small class="text-muted">{{ $h->created_at->format('d M Y g:i A') }}</small>
                        @if($h->note)<div class="small text-muted">{{ $h->note }}</div>@endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="xl-card mb-3">
            <h6>Update Status</h6>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                <select name="status" class="form-select mb-2">
                    @foreach ($statuses as $key => $meta)<option value="{{ $key }}" @selected($order->status==$key)>{{ $meta['label'] }}</option>@endforeach
                </select>
                <input type="text" name="note" class="form-control mb-2" placeholder="Note (optional)">
                <button class="btn btn-primary btn-sm w-100">Update Status</button>
            </form>
        </div>
        <div class="xl-card mb-3">
            <h6>Assign Rider</h6>
            <form method="POST" action="{{ route('admin.orders.rider', $order) }}">
                @csrf
                <select name="rider_id" class="form-select mb-2">
                    <option value="">Select rider</option>
                    @foreach ($riders as $rider)<option value="{{ $rider->id }}" @selected($order->rider_id==$rider->id)>{{ $rider->name }}</option>@endforeach
                </select>
                <button class="btn btn-outline-primary btn-sm w-100">Assign</button>
            </form>
        </div>
        <div class="xl-card mb-3">
            <a href="{{ route('order.receipt', $order) }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100"><i class="fa-solid fa-file-arrow-down"></i> View / Print Receipt</a>
        </div>
        <div class="xl-card">
            <h6>Payment</h6>
            <form method="POST" action="{{ route('admin.orders.payment', $order) }}">
                @csrf
                <select name="payment_status" class="form-select mb-2">
                    @foreach (['unpaid','paid','partial','refunded'] as $ps)<option value="{{ $ps }}" @selected($order->payment_status==$ps)>{{ ucfirst($ps) }}</option>@endforeach
                </select>
                <button class="btn btn-outline-success btn-sm w-100">Update Payment</button>
            </form>
        </div>
    </div>
</div>
@endsection
