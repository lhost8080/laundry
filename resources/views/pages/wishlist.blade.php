@extends('layouts.app')
@section('title', 'Wishlist - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Wishlist" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            @if ($items->isEmpty())
                <div class="text-center"><p>Your wishlist is empty.</p><a href="{{ route('shop.index') }}" class="th-btn">Browse Products</a></div>
            @else
                <div class="row gy-4">
                    @foreach ($items as $product)
                        <div class="col-md-3 col-6"><div class="th-product"><div class="product-img"><a href="{{ route('shop.show', $product) }}"><img src="{{ media($product->image, 'img/product/product_1_1.jpg') }}" class="w-100" alt="{{ $product->name }}"></a></div><div class="product-content text-center"><h3 class="product-title"><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3><span class="price">{{ money($product->price) }}</span><form method="POST" action="{{ route('cart.add', $product) }}" class="mt-2">@csrf<button class="th-btn style3">Add to Cart</button></form></div></div></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
