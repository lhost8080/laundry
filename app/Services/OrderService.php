<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Arr;

/**
 * Central order creation & pricing engine used by the web booking form,
 * the customer portal and the mobile API alike.
 */
class OrderService
{
    /**
     * Create an order from a normalized payload.
     *
     * @param  array  $data  keys: customer_name, customer_email, customer_phone,
     *                       pickup_address, delivery_address, pickup_date, pickup_time,
     *                       delivery_date, delivery_time, pickup_instructions, notes,
     *                       is_express (bool), coupon_code, payment_method, source,
     *                       user_id, branch_id, items (array of {service_id, quantity}).
     */
    public function create(array $data): Order
    {
        $items = $this->resolveItems($data['items'] ?? []);
        $subtotal = $items->sum('subtotal');

        $pickupFee = (float) setting('pickup_fee', 500);
        $deliveryFee = (float) setting('delivery_fee', 500);
        $expressFee = ! empty($data['is_express']) ? (float) setting('express_fee', 1500) : 0;

        $discount = $this->couponDiscount($data['coupon_code'] ?? null, $subtotal);
        $total = max(0, $subtotal + $pickupFee + $deliveryFee + $expressFee - $discount);

        $order = Order::create([
            'user_id' => $data['user_id'] ?? null,
            'branch_id' => $data['branch_id'] ?? null,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'pickup_address' => $data['pickup_address'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? ($data['pickup_address'] ?? null),
            'pickup_date' => $data['pickup_date'] ?? null,
            'pickup_time' => $data['pickup_time'] ?? null,
            'delivery_date' => $data['delivery_date'] ?? null,
            'delivery_time' => $data['delivery_time'] ?? null,
            'pickup_instructions' => $data['pickup_instructions'] ?? null,
            'is_express' => ! empty($data['is_express']),
            'weight_kg' => $data['weight_kg'] ?? null,
            'item_count' => $items->sum('quantity') ?: null,
            'source' => $data['source'] ?? 'web',
            'subtotal' => $subtotal,
            'pickup_fee' => $pickupFee,
            'delivery_fee' => $deliveryFee,
            'express_fee' => $expressFee,
            'discount' => $discount,
            'coupon_code' => $data['coupon_code'] ?? null,
            'total' => $total,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'payment_status' => 'unpaid',
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        foreach ($items as $item) {
            $order->items()->create($item);
        }

        $order->history()->create([
            'status' => 'pending',
            'note' => 'Order placed',
            'changed_by' => $data['user_id'] ?? null,
        ]);

        return $order;
    }

    /** Resolve [{service_id, quantity}] into priced line items. */
    private function resolveItems(array $rawItems)
    {
        return collect($rawItems)
            ->filter(fn ($i) => ! empty($i['service_id']))
            ->map(function ($i) {
                $service = Service::find($i['service_id']);
                if (! $service) {
                    return null;
                }
                $qty = max(1, (float) ($i['quantity'] ?? 1));

                return [
                    'service_id' => $service->id,
                    'name' => $service->title,
                    'price' => (float) $service->price,
                    'unit' => $service->price_unit,
                    'quantity' => $qty,
                    'subtotal' => (float) $service->price * $qty,
                ];
            })
            ->filter()
            ->values();
    }

    /** Very small coupon engine: settings-defined code + percentage/flat. */
    private function couponDiscount(?string $code, float $subtotal): float
    {
        if (! $code) {
            return 0;
        }

        $configured = strtoupper((string) setting('coupon_code'));
        if ($configured === '' || strtoupper($code) !== $configured) {
            return 0;
        }

        $type = setting('coupon_type', 'percent'); // percent | flat
        $value = (float) setting('coupon_value', 10);

        return $type === 'flat' ? min($value, $subtotal) : round($subtotal * ($value / 100), 2);
    }
}
