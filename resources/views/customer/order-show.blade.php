@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('content')
    <x-breadcrumb :title="'Order '.$order->order_number" :items="['My Orders' => route('customer.orders')]" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-9"><x-order-summary :order="$order" /></div>
            </div>
        </div>
    </section>
@endsection
