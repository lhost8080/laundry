<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $order->order_number }} — {{ $siteName }}</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body { color: #333; font-size: 14px; margin: 0; background: #eef1f6; }
        .sheet { max-width: 800px; margin: 24px auto; background: #fff; padding: 40px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .head { display: flex; justify-content: space-between; border-bottom: 3px solid #0d6efd; padding-bottom: 16px; margin-bottom: 24px; }
        .brand { font-size: 28px; font-weight: bold; color: #0d6efd; }
        .muted { color: #777; font-size: 12px; }
        h2 { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eee; }
        th { background: #f5f7fb; }
        .text-right { text-align: right; }
        .cols { display: flex; gap: 24px; margin-top: 16px; }
        .cols > div { flex: 1; }
        .totals { width: 320px; margin-left: auto; margin-top: 16px; }
        .totals td { border: none; padding: 6px 8px; }
        .grand td { font-size: 18px; font-weight: bold; color: #0d6efd; border-top: 2px solid #0d6efd; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 14px; background: #e7f1ff; color: #0d6efd; font-size: 12px; }
        .toolbar { max-width: 800px; margin: 24px auto 0; text-align: right; }
        .btn { display: inline-block; padding: 10px 22px; background: #0d6efd; color: #fff; border: 0; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn.secondary { background: #6c757d; }
        @media print { body { background: #fff; } .sheet { box-shadow: none; margin: 0; max-width: 100%; } .toolbar { display: none; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn secondary">Back</a>
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div>
                <div class="brand">{{ $siteName }}</div>
                <div class="muted">{{ $address }}<br>{{ $contactPhone }} · {{ $contactEmail }}</div>
            </div>
            <div style="text-align:right">
                <h2>RECEIPT</h2>
                <div class="muted">#{{ $order->order_number }}</div>
                <div class="muted">{{ $order->created_at->format('d M Y, g:i A') }}</div>
                <span class="badge">{{ $order->statusLabel() }}</span>
            </div>
        </div>

        <div class="cols">
            <div>
                <strong>Billed To</strong><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_phone }}<br>
                {{ $order->customer_email }}
            </div>
            <div>
                <strong>Pickup / Delivery</strong><br>
                {{ $order->pickup_address }}<br>
                @if ($order->delivery_address){{ $order->delivery_address }}<br>@endif
                @if ($order->branch)<span class="muted">Branch: {{ $order->branch->name }}</span>@endif
            </div>
        </div>

        <table>
            <thead><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-right">{{ rtrim(rtrim($item->quantity, '0'), '.') }} {{ $item->unit }}</td>
                    <td class="text-right">{{ money($item->price) }}</td>
                    <td class="text-right">{{ money($item->subtotal) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr><td>Subtotal</td><td class="text-right">{{ money($order->subtotal) }}</td></tr>
            @if ($order->pickup_fee)<tr><td>Pickup Fee</td><td class="text-right">{{ money($order->pickup_fee) }}</td></tr>@endif
            @if ($order->delivery_fee)<tr><td>Delivery Fee</td><td class="text-right">{{ money($order->delivery_fee) }}</td></tr>@endif
            @if ($order->express_fee)<tr><td>Express Fee</td><td class="text-right">{{ money($order->express_fee) }}</td></tr>@endif
            @if ($order->discount)<tr><td>Discount</td><td class="text-right">-{{ money($order->discount) }}</td></tr>@endif
            <tr class="grand"><td>Total</td><td class="text-right">{{ money($order->total) }}</td></tr>
            <tr><td>Payment</td><td class="text-right">{{ ucfirst($order->payment_status) }} ({{ ucfirst(str_replace('_', ' ', $order->payment_method)) }})</td></tr>
        </table>

        <p style="text-align:center; margin-top:48px;" class="muted">Thank you for choosing {{ $siteName }}!</p>
    </div>

    @if ($autoprint)
        <script>window.addEventListener('load', () => setTimeout(() => window.print(), 400));</script>
    @endif
</body>
</html>
