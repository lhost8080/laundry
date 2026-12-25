@extends('admin.layouts.app')
@section('title', 'Shop Order '.$order->order_number)
@section('page_title', 'Shop Order #'.$order->order_number)
@section('content')
<div class="row g-3">
    <div class="col-lg-8"><div class="xl-card">
        <h5>Items</h5>
        <table class="table"><tbody>
        @foreach ($order->items as $item)<tr><td>{{ $item['name'] }} <small class="text-muted">× {{ $item['quantity'] }}</small></td><td class="text-end">{{ money($item['subtotal']) }}</td></tr>@endforeach
        <tr><td>Shipping</td><td class="text-end">{{ money($order->shipping) }}</td></tr>
        <tr class="fw-bold"><td>Total</td><td class="text-end">{{ money($order->total) }}</td></tr>
        </tbody></table>
        <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }} — {{ $order->customer_phone }}</p>
        <p><strong>Shipping to:</strong> {{ $order->shipping_address }}</p>
    </div></div>
    <div class="col-lg-4"><div class="xl-card">
        <h6>Update</h6>
        <form method="POST" action="{{ route('admin.shop-orders.status', $order) }}">
            @csrf
            <label class="small">Status</label>
            <select name="status" class="form-select mb-2">@foreach (['pending','processing','shipped','delivered','cancelled'] as $s)<option value="{{ $s }}" @selected($order->status==$s)>{{ ucfirst($s) }}</option>@endforeach</select>
            <label class="small">Payment</label>
            <select name="payment_status" class="form-select mb-2">@foreach (['unpaid','paid','refunded'] as $p)<option value="{{ $p }}" @selected($order->payment_status==$p)>{{ ucfirst($p) }}</option>@endforeach</select>
            <button class="btn btn-primary btn-sm w-100">Update</button>
        </form>
    </div></div>
</div>
@endsection
