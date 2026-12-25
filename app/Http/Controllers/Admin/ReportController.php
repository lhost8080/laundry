<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ShopOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);

        $orders = Order::whereBetween('created_at', [$from, $to]);
        $paid = (clone $orders)->where('payment_status', 'paid');

        return view('admin.reports', [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'revenue' => (clone $paid)->sum('total'),
            'ordersCount' => (clone $orders)->count(),
            'completedCount' => (clone $orders)->whereIn('status', ['delivered', 'completed'])->count(),
            'cancelledCount' => (clone $orders)->where('status', 'cancelled')->count(),
            'newCustomers' => User::where('role', 'customer')->whereBetween('created_at', [$from, $to])->count(),
            'shopRevenue' => ShopOrder::whereBetween('created_at', [$from, $to])->where('payment_status', 'paid')->sum('total'),
            'statusBreakdown' => (clone $orders)->selectRaw('status, count(*) as c, sum(total) as t')->groupBy('status')->get(),
            'paymentBreakdown' => Payment::whereBetween('created_at', [$from, $to])->where('status', 'success')
                ->selectRaw('gateway, count(*) as c, sum(amount) as t')->groupBy('gateway')->get(),
            'topServices' => \DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereBetween('orders.created_at', [$from, $to])
                ->selectRaw('order_items.name, count(*) as c, sum(order_items.subtotal) as t')
                ->groupBy('order_items.name')->orderByDesc('t')->limit(8)->get(),
        ]);
    }

    /** Export orders in the selected range as CSV. */
    public function exportOrders(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $orders = Order::with('customer')->whereBetween('created_at', [$from, $to])->latest()->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order Number', 'Customer', 'Phone', 'Status', 'Payment', 'Total', 'Date']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number, $o->customer_name, $o->customer_phone,
                    $o->statusLabel(), $o->payment_status, $o->total,
                    $o->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'orders-'.$from->toDateString().'-to-'.$to->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }

    private function range(Request $request): array
    {
        $from = $request->date('from') ?: now()->startOfMonth();
        $to = ($request->date('to') ?: now())->endOfDay();

        return [$from, $to];
    }
}
