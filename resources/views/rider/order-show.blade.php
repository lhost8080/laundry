@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('content')
    <x-breadcrumb :title="'Order '.$order->order_number" :items="['Rider' => route('rider.dashboard')]" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <div class="row">
                <div class="col-lg-8">
                    <div class="xl-card p-4" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
                        <h4>#{{ $order->order_number }} <span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span></h4>
                        <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }} — <a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></p>
                        <p class="mb-1"><strong>Pickup:</strong> {{ $order->pickup_address }} ({{ optional($order->pickup_date)->format('d M Y') }} {{ $order->pickup_time }})</p>
                        <p class="mb-1"><strong>Delivery:</strong> {{ $order->delivery_address }}</p>
                        <p class="mb-1"><strong>Total:</strong> {{ money($order->total) }} ({{ ucfirst($order->payment_status) }})</p>
                        @if($order->notes)<p><strong>Notes:</strong> {{ $order->notes }}</p>@endif
                        <a href="https://maps.google.com/?q={{ urlencode($order->delivery_address) }}" target="_blank" class="th-btn style3">Open in Maps</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="xl-card p-4" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
                        <h6>Update Status</h6>
                        <form method="POST" action="{{ route('rider.orders.status', $order) }}">
                            @csrf
                            <select name="status" class="form-select mb-2">
                                @foreach ($statuses as $key => $meta)<option value="{{ $key }}">{{ $meta['label'] }}</option>@endforeach
                            </select>
                            <input type="text" name="note" class="form-control mb-2" placeholder="Note (optional)">
                            <button class="th-btn btn-fw w-100">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
