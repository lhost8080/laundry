@extends('layouts.app')

@section('title', 'Our Services - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Services" />

    <section class="space">
        <div class="container">
            <div class="row gy-4">
                @forelse ($services as $service)
                    <div class="col-xl-4 col-md-6">
                        <div class="service-box">
                            <div class="service-box_wrapper">
                                <div class="service-box_img"><img src="{{ media($service->image, 'img/service/service_box_1.jpg') }}" alt="{{ $service->title }}"></div>
                                <div class="service-box_icon"><img src="{{ media($service->icon, 'img/icon/service_box_1.svg') }}" alt="Icon"></div>
                            </div>
                            <div class="box-content" data-bg-src="{{ theme_asset('img/shape/service_shape_1.png') }}">
                                <h3 class="box-title"><a href="{{ route('services.show', $service) }}">{{ $service->title }}</a></h3>
                                <p class="service-box_text">{{ \Illuminate\Support\Str::limit($service->excerpt, 110) }}</p>
                                <a href="{{ route('services.show', $service) }}" class="th-btn border">Read More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center"><p>No services available yet.</p></div>
                @endforelse
            </div>
            <div class="mt-5">{{ $services->links() }}</div>
        </div>
    </section>
@endsection
