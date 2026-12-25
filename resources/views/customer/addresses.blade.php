@extends('layouts.app')

@section('title', 'My Addresses - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="My Addresses" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

                    <h4 class="mb-3">Saved Addresses</h4>
                    <div class="row gy-3 mb-4">
                        @forelse ($addresses as $address)
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $address->label ?: ucfirst($address->type) }}</strong>
                                        @if ($address->is_default)<span class="badge bg-success">Default</span>@endif
                                    </div>
                                    <p class="mb-1 small">{{ $address->fullAddress() }}</p>
                                    <p class="mb-2 small text-muted">{{ $address->contact_name }} · {{ $address->phone }}</p>
                                    <div class="d-flex gap-2">
                                        @unless ($address->is_default)
                                            <form method="POST" action="{{ route('customer.addresses.default', $address) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Make Default</button></form>
                                        @endunless
                                        <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}" onsubmit="return confirm('Delete this address?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><p class="text-muted">You have no saved addresses yet.</p></div>
                        @endforelse
                    </div>

                    <div class="contact-form-wrap">
                        <h5 class="mb-3">Add New Address</h5>
                        <form method="POST" action="{{ route('customer.addresses.store') }}" class="row gy-3">
                            @csrf
                            <div class="col-md-6"><label>Label</label><input type="text" name="label" class="form-control" placeholder="Home, Office..."></div>
                            <div class="col-md-6"><label>Type</label><select name="type" class="form-select"><option value="both">Pickup &amp; Delivery</option><option value="pickup">Pickup only</option><option value="delivery">Delivery only</option></select></div>
                            <div class="col-md-6"><label>Contact Name</label><input type="text" name="contact_name" class="form-control" value="{{ auth()->user()->name }}"></div>
                            <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}"></div>
                            <div class="col-12"><label>Address</label><input type="text" name="address" class="form-control" required></div>
                            <div class="col-md-4"><label>LGA</label><input type="text" name="lga" class="form-control"></div>
                            <div class="col-md-4"><label>City</label><input type="text" name="city" class="form-control"></div>
                            <div class="col-md-4"><label>State</label><input type="text" name="state" class="form-control"></div>
                            <div class="col-12"><div class="form-check"><input type="checkbox" name="is_default" value="1" class="form-check-input" id="def"><label for="def" class="form-check-label">Set as default</label></div></div>
                            <div class="col-12"><button class="th-btn">Add Address</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
