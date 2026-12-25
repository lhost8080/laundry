@extends('admin.layouts.app')
@section('title', 'Reports')
@section('page_title', 'Reports & Analytics')
@section('content')
<form method="GET" class="d-flex gap-2 align-items-end mb-4">
    <div><label class="form-label small">From</label><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
    <div><label class="form-label small">To</label><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
    <button class="btn btn-sm btn-primary">Apply</button>
    <a href="{{ route('admin.reports.orders.csv', ['from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-file-csv"></i> Export Orders CSV</a>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card" style="background:#198754"><div style="font-size:24px;font-weight:700">{{ money($revenue) }}</div>Laundry Revenue</div></div>
    <div class="col-md-3"><div class="stat-card" style="background:#0d6efd"><div style="font-size:24px;font-weight:700">{{ $ordersCount }}</div>Total Orders</div></div>
    <div class="col-md-3"><div class="stat-card" style="background:#6f42c1"><div style="font-size:24px;font-weight:700">{{ $completedCount }}</div>Completed</div></div>
    <div class="col-md-3"><div class="stat-card" style="background:#fd7e14"><div style="font-size:24px;font-weight:700">{{ $newCustomers }}</div>New Customers</div></div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="xl-card"><h6>Orders by Status</h6>
            <table class="table table-sm"><tbody>
            @foreach ($statusBreakdown as $s)<tr><td>{{ config('xlaundry.order_statuses.'.$s->status.'.label', $s->status) }}</td><td class="text-end">{{ $s->c }}</td><td class="text-end">{{ money($s->t) }}</td></tr>@endforeach
            </tbody></table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="xl-card"><h6>Payments by Gateway</h6>
            <table class="table table-sm"><tbody>
            @forelse ($paymentBreakdown as $p)<tr><td>{{ Str::headline($p->gateway) }}</td><td class="text-end">{{ $p->c }}</td><td class="text-end">{{ money($p->t) }}</td></tr>@empty<tr><td class="text-muted">No payments</td></tr>@endforelse
            </tbody></table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="xl-card"><h6>Top Services</h6>
            <table class="table table-sm"><tbody>
            @forelse ($topServices as $t)<tr><td>{{ $t->name }}</td><td class="text-end">{{ $t->c }}</td><td class="text-end">{{ money($t->t) }}</td></tr>@empty<tr><td class="text-muted">No data</td></tr>@endforelse
            </tbody></table>
        </div>
    </div>
</div>
@endsection
