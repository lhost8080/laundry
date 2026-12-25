@extends('layouts.app')

@section('title', 'Search - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Search Results" />

    <section class="space">
        <div class="container">
            <form method="GET" action="{{ route('search') }}" class="mb-5">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" value="{{ $q }}" placeholder="Search services and posts...">
                    <button class="th-btn">Search</button>
                </div>
            </form>

            @if ($q === '')
                <p>Type something to search.</p>
            @else
                <h4 class="mb-3">Services</h4>
                <div class="row gy-4 mb-5">
                    @forelse ($services as $service)
                        <div class="col-md-4"><div class="service-box"><div class="box-content" data-bg-src="{{ theme_asset('img/shape/service_shape_1.png') }}"><h3 class="box-title"><a href="{{ route('services.show', $service) }}">{{ $service->title }}</a></h3><a href="{{ route('services.show', $service) }}" class="th-btn border">Read More</a></div></div></div>
                    @empty
                        <p>No matching services.</p>
                    @endforelse
                </div>
                <h4 class="mb-3">Blog Posts</h4>
                <div class="row gy-4">
                    @forelse ($posts as $post)
                        <div class="col-md-4"><div class="blog-card"><div class="blog-content"><h3 class="box-title"><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3></div></div></div>
                    @empty
                        <p>No matching posts.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </section>
@endsection
