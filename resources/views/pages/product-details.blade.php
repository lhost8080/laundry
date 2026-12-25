@extends('layouts.app')
@section('title', $product->name.' - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb :title="$product->name" :items="['Shop' => route('shop.index')]" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <div class="row">
                <div class="col-md-6 mb-4"><img src="{{ media($product->image, 'img/product/product_1_1.jpg') }}" alt="{{ $product->name }}" class="w-100"></div>
                <div class="col-md-6">
                    <h2>{{ $product->name }}</h2>
                    <p class="price h4 text-theme">{{ money($product->price) }} @if($product->compare_price)<del class="text-muted h6">{{ money($product->compare_price) }}</del>@endif</p>
                    <p>{{ $product->short_description }}</p>
                    <p class="{{ $product->inStock() ? 'text-success' : 'text-danger' }}">{{ $product->inStock() ? 'In Stock ('.$product->stock.')' : 'Out of Stock' }}</p>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2">@csrf
                            <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:90px">
                            <button class="th-btn" {{ $product->inStock() ? '' : 'disabled' }}>Add to Cart</button>
                        </form>
                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}">@csrf<button class="th-btn style3"><i class="fa-regular fa-heart"></i></button></form>
                    </div>
                    <div class="mt-4">{!! $product->description !!}</div>
                </div>
            </div>
            @if ($related->isNotEmpty())
                <h3 class="mt-5 mb-3">Related Products</h3>
                <div class="row gy-4">
                    @foreach ($related as $r)
                        <div class="col-md-3 col-6"><div class="th-product"><div class="product-img"><a href="{{ route('shop.show', $r) }}"><img src="{{ media($r->image, 'img/product/product_1_1.jpg') }}" class="w-100" alt="{{ $r->name }}"></a></div><div class="product-content text-center"><h3 class="product-title"><a href="{{ route('shop.show', $r) }}">{{ $r->name }}</a></h3><span class="price">{{ money($r->price) }}</span></div></div></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
