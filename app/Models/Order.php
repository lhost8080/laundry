<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'branch_id', 'rider_id', 'status',
        'customer_name', 'customer_email', 'customer_phone',
        'pickup_address', 'delivery_address', 'pickup_date', 'pickup_time',
        'delivery_date', 'delivery_time', 'pickup_instructions',
        'is_express', 'weight_kg', 'item_count', 'source',
        'subtotal', 'pickup_fee', 'delivery_fee', 'express_fee', 'discount',
        'coupon_code', 'total', 'payment_method', 'payment_status', 'notes',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'delivery_date' => 'date',
        'is_express' => 'boolean',
        'weight_kg' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'pickup_fee' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'express_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->order_number ??= static::generateNumber();
        });
    }

    public static function generateNumber(): string
    {
        return 'XL'.now()->format('ymd').strtoupper(Str::random(4));
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /** Record a status change and log it to the history trail. */
    public function transitionTo(string $status, ?string $note = null, ?int $userId = null): void
    {
        $this->update(['status' => $status]);
        $this->history()->create([
            'status' => $status,
            'note' => $note,
            'changed_by' => $userId ?? auth()->id(),
        ]);
    }

    public function statusMeta(): array
    {
        return config("xlaundry.order_statuses.{$this->status}", ['label' => Str::headline($this->status), 'color' => 'secondary', 'active' => true]);
    }

    public function statusLabel(): string
    {
        return $this->statusMeta()['label'];
    }

    public function scopeActive(Builder $query): Builder
    {
        $active = collect(config('xlaundry.order_statuses'))->filter(fn ($m) => $m['active'])->keys()->all();

        return $query->whereIn('status', $active);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
