@extends('layouts.app')
@section('title', 'Track Order - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Track Your Order" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <div class="row justify-content-center mb-5">
                <div class="col-lg-7">
                    <form method="GET" action="{{ route('order.track.form') }}" class="d-flex gap-2">
                        <input type="text" name="order_number" class="form-control" placeholder="Enter your order number e.g. XL240714ABCD" value="{{ $order->order_number ?? '' }}" required>
                        <button class="th-btn">Track</button>
                    </form>
                </div>
            </div>
            @if ($order)
                <x-order-summary :order="$order" />
            @endif
        </div>
    </section>
@endsection
