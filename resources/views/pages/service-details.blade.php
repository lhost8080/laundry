@extends('layouts.app')

@section('title', ($service->meta_title ?: $service->title).' - '.setting('site_name', 'X-Laundry'))
@section('meta_description', $service->meta_description ?: $service->excerpt)

@section('content')
    <x-breadcrumb :title="$service->title" :items="['Services' => route('services.index')]" />

    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 order-lg-1 order-2">
                    <aside class="sidebar-area">
                        <div class="widget widget_categories">
                            <h3 class="widget_title">Categories</h3>
                            <ul>
                                @foreach ($categories as $cat)
                                    <li><a href="{{ route('services.index') }}">{{ $cat->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="widget widget-contact" data-bg-src="{{ theme_asset('img/bg/why_bg_1.png') }}">
                            <h3 class="widget_title text-white">Need Help?</h3>
                            <p class="text-white">Schedule a pickup and let our specialists handle the rest.</p>
                            <a href="{{ route('booking.create') }}" class="th-btn style2">Schedule A Pickup</a>
                        </div>
                    </aside>
                </div>
                <div class="col-lg-8 order-lg-2 order-1">
                    <div class="service-details">
                        <div class="page-img mb-30">
                            <img src="{{ media($service->image, 'img/service/service_details.jpg') }}" alt="{{ $service->title }}" class="w-100">
                        </div>
                        <h2 class="page-title">{{ $service->title }}</h2>
                        <div class="d-flex flex-wrap gap-4 mb-3">
                            <span><i class="fa-solid fa-tag text-theme"></i> <strong>{{ money($service->price) }}</strong> {{ $service->price_unit }}</span>
                            @if ($service->duration)<span><i class="fa-solid fa-clock text-theme"></i> {{ $service->duration }}</span>@endif
                        </div>
                        <div class="page-text">{!! nl2br(e($service->description)) !!}</div>
                        <div class="btn-group mt-30 justify-content-start">
                            <a href="{{ route('booking.create') }}" class="th-btn">Book This Service</a>
                        </div>
                    </div>

                    <x-reviews :reviews="$reviews" title="What Customers Say" />

                    @if ($related->isNotEmpty())
                        <h3 class="mt-5 mb-4">Related Services</h3>
                        <div class="row gy-4">
                            @foreach ($related as $rel)
                                <div class="col-md-4">
                                    <div class="service-box">
                                        <div class="service-box_wrapper">
                                            <div class="service-box_img"><img src="{{ media($rel->image, 'img/service/service_box_1.jpg') }}" alt="{{ $rel->title }}"></div>
                                        </div>
                                        <div class="box-content" data-bg-src="{{ theme_asset('img/shape/service_shape_1.png') }}">
                                            <h3 class="box-title"><a href="{{ route('services.show', $rel) }}">{{ $rel->title }}</a></h3>
                                            <a href="{{ route('services.show', $rel) }}" class="th-btn border">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
