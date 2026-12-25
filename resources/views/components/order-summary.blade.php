@props(['order', 'statuses' => null])
@php $statuses = $statuses ?? config('xlaundry.order_statuses'); @endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="xl-card p-4" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Order #{{ $order->order_number }}</h4>
                <span class="badge bg-{{ $order->statusMeta()['color'] }}">{{ $order->statusLabel() }}</span>
            </div>
            <table class="table table-borderless mb-0">
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->name }} <small class="text-muted">× {{ rtrim(rtrim($item->quantity, '0'), '.') }} {{ $item->unit }}</small></td>
                            <td class="text-end">{{ money($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                    <tr><td>Subtotal</td><td class="text-end">{{ money($order->subtotal) }}</td></tr>
                    @if ($order->pickup_fee)<tr><td>Pickup Fee</td><td class="text-end">{{ money($order->pickup_fee) }}</td></tr>@endif
                    @if ($order->delivery_fee)<tr><td>Delivery Fee</td><td class="text-end">{{ money($order->delivery_fee) }}</td></tr>@endif
                    @if ($order->express_fee)<tr><td>Express Fee</td><td class="text-end">{{ money($order->express_fee) }}</td></tr>@endif
                    @if ($order->discount)<tr><td>Discount</td><td class="text-end text-success">−{{ money($order->discount) }}</td></tr>@endif
                    <tr class="fw-bold border-top"><td>Total</td><td class="text-end">{{ money($order->total) }}</td></tr>
                </tbody>
            </table>
            @auth
                @if ($order->user_id === auth()->id() || auth()->user()->isStaff())
                    <a href="{{ route('order.receipt', $order) }}" target="_blank" class="th-btn style3 w-100 text-center mb-2"><i class="fa-solid fa-file-arrow-down"></i> View / Download Receipt</a>
                @endif
                @if ($order->user_id === auth()->id() && $order->payment_status !== 'paid' && $order->status !== 'cancelled')
                    <a href="{{ route('order.pay', $order) }}" class="th-btn w-100 text-center">Pay {{ money($order->total) }}</a>
                @endif

                @if ($order->user_id === auth()->id() && in_array($order->status, ['delivered', 'completed']) && ! $order->review()->exists())
                    <hr>
                    <h6>Leave a Review</h6>
                    <form method="POST" action="{{ route('order.review', $order) }}">
                        @csrf
                        <div class="mb-2">
                            <select name="rating" class="form-select form-select-sm">
                                @for ($r = 5; $r >= 1; $r--)<option value="{{ $r }}">{{ $r }} Star{{ $r > 1 ? 's' : '' }}</option>@endfor
                            </select>
                        </div>
                        <input type="text" name="title" class="form-control form-control-sm mb-2" placeholder="Title (optional)">
                        <textarea name="body" class="form-control form-control-sm mb-2" rows="2" placeholder="Your review"></textarea>
                        <button class="th-btn style3">Submit Review</button>
                    </form>
                @endif
            @endauth
            <hr>
            <div class="row small">
                <div class="col-6 mb-2"><strong>Pickup</strong><br>{{ $order->pickup_address }}<br>{{ optional($order->pickup_date)->format('d M Y') }} {{ $order->pickup_time }}</div>
                <div class="col-6 mb-2"><strong>Delivery</strong><br>{{ $order->delivery_address }}<br>{{ optional($order->delivery_date)->format('d M Y') }} {{ $order->delivery_time }}</div>
                <div class="col-6"><strong>Payment</strong><br>{{ config("xlaundry.payment_methods.{$order->payment_method}", ucfirst($order->payment_method)) }} — <span class="text-capitalize">{{ $order->payment_status }}</span></div>
                @if ($order->rider)<div class="col-6"><strong>Rider</strong><br>{{ $order->rider->name }}</div>@endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="xl-card p-4" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <h5 class="mb-3">Progress</h5>
            <ul class="list-unstyled mb-0">
                @forelse ($order->history as $entry)
                    <li class="d-flex mb-3">
                        <div class="me-3"><span class="d-inline-block rounded-circle bg-{{ config("xlaundry.order_statuses.{$entry->status}.color", 'secondary') }}" style="width:12px;height:12px;margin-top:5px;"></span></div>
                        <div>
                            <div class="fw-semibold">{{ $entry->statusLabel() }}</div>
                            @if ($entry->note)<small class="text-muted d-block">{{ $entry->note }}</small>@endif
                            <small class="text-muted">{{ $entry->created_at->format('d M Y, g:i A') }}</small>
                        </div>
                    </li>
                @empty
                    <li class="text-muted">No updates yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
