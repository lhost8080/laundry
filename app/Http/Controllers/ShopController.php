<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ShopOrder;
use App\Services\CartService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(private CartService $cart)
    {
        abort_unless(module_enabled('shop'), 404);
    }

    public function index(Request $request)
    {
        $query = Product::active()->ordered();

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }
        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%$search%");
        }

        return view('pages.shop', [
            'products' => $query->paginate(9)->withQueryString(),
            'categories' => ProductCategory::active()->ordered()->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('pages.product-details', [
            'product' => $product->load('category'),
            'related' => Product::active()->where('id', '!=', $product->id)
                ->where('product_category_id', $product->product_category_id)->limit(4)->get(),
        ]);
    }

    public function addToCart(Request $request, Product $product)
    {
        $this->cart->add($product->id, (int) $request->input('quantity', 1));

        return back()->with('status', "{$product->name} added to cart.");
    }

    public function cart()
    {
        return view('pages.cart', ['items' => $this->cart->items(), 'subtotal' => $this->cart->subtotal()]);
    }

    public function updateCart(Request $request)
    {
        foreach ((array) $request->input('quantities', []) as $productId => $qty) {
            $this->cart->update((int) $productId, (int) $qty);
        }

        return back()->with('status', 'Cart updated.');
    }

    public function removeFromCart(Product $product)
    {
        $this->cart->remove($product->id);

        return back()->with('status', 'Item removed.');
    }

    public function wishlist()
    {
        return view('pages.wishlist', ['items' => $this->cart->wishlist()]);
    }

    public function toggleWishlist(Product $product)
    {
        $added = $this->cart->toggleWishlist($product->id);

        return back()->with('status', $added ? 'Added to wishlist.' : 'Removed from wishlist.');
    }

    public function checkout()
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('status', 'Your cart is empty.');
        }

        return view('pages.checkout', ['items' => $items, 'subtotal' => $this->cart->subtotal()]);
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:40'],
        ]);

        $items = $this->cart->items();
        abort_if($items->isEmpty(), 422, 'Cart is empty.');

        $subtotal = $this->cart->subtotal();
        $shipping = (float) setting('shop_shipping_fee', 1000);

        $order = ShopOrder::create([
            'user_id' => auth()->id(),
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'],
            'shipping_address' => $data['shipping_address'],
            'items' => $items->map(fn ($i) => [
                'name' => $i['product']->name,
                'price' => (float) $i['product']->price,
                'quantity' => $i['quantity'],
                'subtotal' => $i['subtotal'],
            ])->all(),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'payment_method' => $data['payment_method'] ?? 'cash',
        ]);

        // Decrement stock.
        foreach ($items as $i) {
            $i['product']->decrement('stock', min($i['quantity'], $i['product']->stock));
        }

        $this->cart->clear();

        return redirect()->route('shop.index')->with('status', "Order {$order->order_number} placed successfully!");
    }
}
