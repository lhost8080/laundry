@extends('layouts.app')
@section('title', 'Subscriptions - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Subscriptions" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    <h4 class="mb-3">My Subscriptions</h4>
                    @forelse ($subscriptions as $sub)
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                            <div><strong>{{ $sub->plan_name }}</strong> — {{ money($sub->price) }}<br><small class="text-muted">Next renewal: {{ optional($sub->next_renewal_at)->format('d M Y') }}</small></div>
                            <div><span class="badge bg-{{ $sub->status==='active'?'success':'secondary' }}">{{ Str::headline($sub->status) }}</span>
                            @if($sub->status==='active')<form method="POST" action="{{ route('customer.subscriptions.cancel', $sub) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger ms-2">Cancel</button></form>@endif</div>
                        </div>
                    @empty
                        <p class="text-muted">You have no active subscriptions.</p>
                    @endforelse

                    <h4 class="mt-5 mb-3">Available Plans</h4>
                    <div class="row gy-3">
                        @forelse ($plans as $plan)
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h5>{{ $plan->name }}</h5>
                                    <p class="mb-2">{{ money($plan->price) }} <small>/ {{ $plan->interval_days }} days</small></p>
                                    <form method="POST" action="{{ route('customer.subscriptions.store') }}">@csrf<input type="hidden" name="pricing_plan_id" value="{{ $plan->id }}"><button class="th-btn">Subscribe</button></form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No subscription plans available. Mark a pricing plan as a subscription in the admin.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
