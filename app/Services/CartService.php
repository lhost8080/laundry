<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const CART = 'cart';
    private const WISHLIST = 'wishlist';

    public function add(int $productId, int $qty = 1): void
    {
        $cart = session(self::CART, []);
        $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $qty);
        session([self::CART => $cart]);
    }

    public function update(int $productId, int $qty): void
    {
        $cart = session(self::CART, []);
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }
        session([self::CART => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = session(self::CART, []);
        unset($cart[$productId]);
        session([self::CART => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::CART);
    }

    public function raw(): array
    {
        return session(self::CART, []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    /** @return Collection<int, array{product: Product, quantity: int, subtotal: float}> */
    public function items(): Collection
    {
        $cart = $this->raw();
        if (empty($cart)) {
            return collect();
        }

        return Product::whereIn('id', array_keys($cart))->get()->map(fn (Product $p) => [
            'product' => $p,
            'quantity' => $cart[$p->id],
            'subtotal' => (float) $p->price * $cart[$p->id],
        ])->values();
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    // ---------- Wishlist ----------

    public function toggleWishlist(int $productId): bool
    {
        $list = session(self::WISHLIST, []);
        if (in_array($productId, $list, true)) {
            $list = array_values(array_diff($list, [$productId]));
            $added = false;
        } else {
            $list[] = $productId;
            $added = true;
        }
        session([self::WISHLIST => $list]);

        return $added;
    }

    public function wishlist(): Collection
    {
        $ids = session(self::WISHLIST, []);

        return empty($ids) ? collect() : Product::whereIn('id', $ids)->get();
    }
}
