@extends('layouts.app')
@section('title', 'Checkout - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Checkout" />
    <section class="space">
        <div class="container">
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('checkout.place') }}" class="row g-4">
                @csrf
                <div class="col-lg-7">
                    <div class="contact-form-wrap">
                        <h4 class="mb-3">Billing Details</h4>
                        <div class="row gy-3">
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name', optional(auth()->user())->name) }}" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email', optional(auth()->user())->email) }}" required></div>
                            <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone') }}" required></div>
                            <div class="col-md-6">
                                <select name="payment_method" class="form-select">
                                    <option value="cash">Cash on Delivery</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div class="col-12"><textarea name="shipping_address" class="form-control" rows="2" placeholder="Shipping Address" required>{{ old('shipping_address') }}</textarea></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="contact-form-wrap">
                        <h4 class="mb-3">Your Order</h4>
                        <table class="table"><tbody>
                        @foreach ($items as $item)<tr><td>{{ $item['product']->name }} × {{ $item['quantity'] }}</td><td class="text-end">{{ money($item['subtotal']) }}</td></tr>@endforeach
                        <tr><td>Shipping</td><td class="text-end">{{ money(setting('shop_shipping_fee', 1000)) }}</td></tr>
                        <tr class="fw-bold"><td>Total</td><td class="text-end">{{ money($subtotal + (float) setting('shop_shipping_fee', 1000)) }}</td></tr>
                        </tbody></table>
                        <button class="th-btn btn-fw w-100">Place Order</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
