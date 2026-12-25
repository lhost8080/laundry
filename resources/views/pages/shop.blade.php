@extends('layouts.app')
@section('title', 'Shop - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Shop" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="widget widget_categories">
                        <h3 class="widget_title">Categories</h3>
                        <ul>
                            <li><a href="{{ route('shop.index') }}">All Products</a></li>
                            @foreach ($categories as $cat)<li><a href="{{ route('shop.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>@endforeach
                        </ul>
                    </div>
                    <a href="{{ route('cart') }}" class="th-btn w-100 mb-2">View Cart</a>
                    <a href="{{ route('wishlist') }}" class="th-btn style3 w-100">Wishlist</a>
                </div>
                <div class="col-lg-9">
                    <div class="row gy-4">
                        @forelse ($products as $product)
                            <div class="col-md-4 col-6">
                                <div class="th-product">
                                    <div class="product-img"><a href="{{ route('shop.show', $product) }}"><img src="{{ media($product->image, 'img/product/product_1_1.jpg') }}" alt="{{ $product->name }}" class="w-100"></a></div>
                                    <div class="product-content text-center">
                                        <h3 class="product-title"><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
                                        <span class="price">{{ money($product->price) }}</span>
                                        <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-2">@csrf<button class="th-btn style3">Add to Cart</button></form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No products available.</p>
                        @endforelse
                    </div>
                    <div class="mt-5">{{ $products->links() }}</div>
                </div>
            </div>
        </div>
    </section>
@endsection
