@extends('layouts.app')
@section('title', 'My Wallet - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="My Wallet" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                    <div class="row gy-3 mb-4">
                        <div class="col-md-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ money($user->wallet_balance) }}</h2><p class="box-text">Wallet Balance</p></div></div></div>
                        <div class="col-md-6"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $user->loyalty_points }}</h2><p class="box-text">Loyalty Points</p></div></div></div>
                    </div>
                    @if (module_enabled('loyalty') && $user->loyalty_points > 0)
                        <div class="contact-form-wrap mb-4">
                            <h5>Redeem Loyalty Points</h5>
                            <p class="small text-muted mb-2">1 point = {{ money(setting('loyalty_redeem_value', 1)) }} wallet credit.</p>
                            <form method="POST" action="{{ route('customer.loyalty.redeem') }}" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="points" class="form-control" min="1" max="{{ $user->loyalty_points }}" value="{{ $user->loyalty_points }}">
                                <button class="th-btn">Redeem</button>
                            </form>
                        </div>
                    @endif
                    <div class="contact-form-wrap mb-4">
                        <h5>Fund Wallet</h5>
                        <form method="POST" action="{{ route('customer.wallet.fund') }}" class="row gy-2 align-items-end">
                            @csrf
                            <div class="col-md-5"><label>Amount (₦)</label><input type="number" name="amount" class="form-control" min="100" value="1000" required></div>
                            <div class="col-md-4"><label>Method</label><select name="gateway" class="form-select">@if(module_enabled('paystack'))<option value="paystack">Paystack</option>@endif @if(module_enabled('flutterwave'))<option value="flutterwave">Flutterwave</option>@endif</select></div>
                            <div class="col-md-3"><button class="th-btn btn-fw">Fund</button></div>
                        </form>
                    </div>
                    <h5 class="mb-3">Transactions</h5>
                    <table class="table">
                        <thead><tr><th>Date</th><th>Reason</th><th>Type</th><th class="text-end">Amount</th><th class="text-end">Balance</th></tr></thead>
                        <tbody>
                        @forelse ($transactions as $t)
                            <tr>
                                <td>{{ $t->created_at->format('d M Y') }}</td>
                                <td>{{ Str::headline($t->reason) }}<br><small class="text-muted">{{ $t->description }}</small></td>
                                <td><span class="badge bg-{{ $t->type==='credit'?'success':'secondary' }}">{{ ucfirst($t->type) }}</span></td>
                                <td class="text-end">{{ $t->type==='credit'?'+':'−' }}{{ money($t->amount) }}</td>
                                <td class="text-end">{{ money($t->balance_after) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No transactions yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
