@extends('admin.layouts.app')
@section('title', 'Payments')
@section('page_title', 'Payments')
@section('content')
<div class="mb-3">
    <form method="GET" class="d-flex gap-2" style="max-width:280px">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach (['pending','success','failed'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
    </form>
</div>
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Reference</th><th>Customer</th><th>Purpose</th><th>Gateway</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td><small>{{ $p->reference }}</small></td>
                    <td>{{ optional($p->user)->name ?? '—' }}@if($p->order)<br><small class="text-muted">#{{ $p->order->order_number }}</small>@endif</td>
                    <td>{{ Str::headline($p->purpose) }}</td>
                    <td>{{ Str::headline($p->gateway) }}</td>
                    <td>{{ money($p->amount) }}</td>
                    <td><span class="badge bg-{{ $p->status==='success'?'success':($p->status==='pending'?'warning':'danger') }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        @if ($p->status === 'pending' && in_array($p->gateway, ['bank_transfer','cash','pos']))
                            <form method="POST" action="{{ route('admin.payments.confirm', $p) }}" onsubmit="return confirm('Confirm this payment?')">@csrf<button class="btn btn-sm btn-success">Confirm</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No payments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $payments->links() }}
</div>
@endsection
