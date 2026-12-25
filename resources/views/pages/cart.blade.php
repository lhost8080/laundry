@extends('layouts.app')
@section('title', 'Cart - '.setting('site_name', 'X-Laundry'))
@section('content')
    <x-breadcrumb title="Cart" />
    <section class="space">
        <div class="container">
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            @if ($items->isEmpty())
                <div class="text-center"><p>Your cart is empty.</p><a href="{{ route('shop.index') }}" class="th-btn">Continue Shopping</a></div>
            @else
                <form method="POST" action="{{ route('cart.update') }}">
                    @csrf
                    <table class="table align-middle">
                        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['product']->name }}</td>
                                <td>{{ money($item['product']->price) }}</td>
                                <td><input type="number" name="quantities[{{ $item['product']->id }}]" value="{{ $item['quantity'] }}" min="0" class="form-control" style="width:90px"></td>
                                <td>{{ money($item['subtotal']) }}</td>
                                <td><form method="POST" action="{{ route('cart.remove', $item['product']) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="th-btn style3">Update Cart</button>
                        <div class="text-end"><h4>Subtotal: {{ money($subtotal) }}</h4><a href="{{ route('checkout') }}" class="th-btn">Proceed to Checkout</a></div>
                    </div>
                </form>
            @endif
        </div>
    </section>
@endsection
