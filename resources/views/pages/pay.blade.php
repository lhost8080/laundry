@extends('layouts.app')
@section('title', 'Pay Order '.$order->order_number)
@section('content')
    <x-breadcrumb :title="'Pay Order '.$order->order_number" :items="['My Orders' => route('customer.orders')]" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-2">Pay {{ money($order->total) }}</h3>
                        <p class="text-center text-muted">Order #{{ $order->order_number }}</p>
                        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                        <form method="POST" action="{{ route('order.pay.process', $order) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="mb-2 d-block fw-semibold">Choose payment method</label>
                                @php $methods = ['paystack'=>'Paystack (Card / Transfer)','flutterwave'=>'Flutterwave','wallet'=>'Wallet ('.money(auth()->user()->wallet_balance).')','bank_transfer'=>'Bank Transfer','cash'=>'Cash on Delivery']; @endphp
                                @foreach ($methods as $val => $label)
                                    @if (($val==='paystack' && !module_enabled('paystack')) || ($val==='flutterwave' && !module_enabled('flutterwave')) || ($val==='wallet' && !module_enabled('wallet'))) @continue @endif
                                    <div class="form-check"><input class="form-check-input" type="radio" name="gateway" value="{{ $val }}" id="g-{{ $val }}" @checked($loop->first)><label class="form-check-label" for="g-{{ $val }}">{{ $label }}</label></div>
                                @endforeach
                            </div>
                            @if (setting('bank_details'))<div class="alert alert-info small"><strong>Bank transfer:</strong><br>{!! nl2br(e(setting('bank_details'))) !!}</div>@endif
                            <button class="th-btn btn-fw">Proceed to Pay</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
