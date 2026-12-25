@extends('layouts.app')

@section('title', 'Schedule A Pickup - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Schedule A Pickup" />

    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Book Your Laundry Pickup</h3>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                        <form method="POST" action="{{ route('booking.store') }}" class="row gy-3">
                            @csrf
                            <div class="col-md-6"><label>Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name', optional(auth()->user())->name) }}" required></div>
                            <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', optional(auth()->user())->email) }}" required></div>
                            <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', optional(auth()->user())->phone) }}" required></div>
                            <div class="col-md-6">
                                <label>Service</label>
                                <select name="service_id" class="form-select" required>
                                    <option value="">Select Service</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }} — {{ money($service->price) }} {{ $service->price_unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4"><label>Quantity</label><input type="number" name="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required></div>
                            <div class="col-md-4"><label>Pickup Date</label><input type="date" name="pickup_date" class="form-control" value="{{ old('pickup_date', now()->addDay()->toDateString()) }}" required></div>
                            <div class="col-md-4"><label>Pickup Time</label><input type="text" name="pickup_time" class="form-control" placeholder="e.g. 10:00 AM" value="{{ old('pickup_time') }}"></div>
                            @if ($addresses->isNotEmpty())
                                <div class="col-12">
                                    <label>Use a saved address</label>
                                    <select class="form-select" id="savedAddress">
                                        <option value="">— Choose saved address —</option>
                                        @foreach ($addresses as $addr)
                                            <option value="{{ $addr->fullAddress() }}">{{ $addr->label ?: ucfirst($addr->type) }} — {{ $addr->fullAddress() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-6"><label>Pickup Address</label><input type="text" name="pickup_address" id="pickupAddress" class="form-control" value="{{ old('pickup_address') }}" required></div>
                            <div class="col-md-6"><label>Delivery Address <small class="text-muted">(leave blank to use pickup)</small></label><input type="text" name="delivery_address" class="form-control" value="{{ old('delivery_address') }}"></div>
                            <div class="col-md-6">
                                <label>Payment Method</label>
                                <select name="payment_method" class="form-select">
                                    @foreach (config('xlaundry.payment_methods') as $val => $label)
                                        <option value="{{ $val }}" @selected(old('payment_method') == $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6"><label>Coupon Code</label><input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code') }}"></div>
                            <div class="col-12"><div class="form-check"><input type="hidden" name="is_express" value="0"><input type="checkbox" name="is_express" value="1" class="form-check-input" id="express" {{ old('is_express') ? 'checked' : '' }}><label class="form-check-label" for="express">Express service (same-day) — extra {{ money(setting('express_fee', 1500)) }}</label></div></div>
                            <div class="col-12"><label>Notes / Special Instructions</label><textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea></div>
                            <div class="col-12 text-center"><button class="th-btn">Request Pickup</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('savedAddress')?.addEventListener('change', function () {
        if (this.value) document.getElementById('pickupAddress').value = this.value;
    });
</script>
@endpush
