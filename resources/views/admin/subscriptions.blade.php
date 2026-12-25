@extends('admin.layouts.app')
@section('title', 'Subscriptions')
@section('page_title', 'Subscriptions')
@section('content')
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Customer</th><th>Plan</th><th>Price</th><th>Status</th><th>Next Renewal</th><th></th></tr></thead>
            <tbody>
            @forelse ($subscriptions as $s)
                <tr>
                    <td>{{ optional($s->user)->name }}</td>
                    <td>{{ $s->plan_name }}</td>
                    <td>{{ money($s->price) }}</td>
                    <td><span class="badge bg-{{ $s->status==='active'?'success':($s->status==='past_due'?'warning':'secondary') }}">{{ Str::headline($s->status) }}</span></td>
                    <td>{{ optional($s->next_renewal_at)->format('d M Y') }}</td>
                    <td>@if($s->status==='active')<form method="POST" action="{{ route('admin.subscriptions.cancel', $s) }}" onsubmit="return confirm('Cancel?')">@csrf<button class="btn btn-sm btn-outline-danger">Cancel</button></form>@endif</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No subscriptions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $subscriptions->links() }}
</div>
@endsection
