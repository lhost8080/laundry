@extends('layouts.app')

@section('title', 'Gallery - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Gallery" />

    <section class="space">
        <div class="container">
            <div class="filter-menu-active text-center mb-40">
                <button data-filter="*" class="th-btn style3 active">All</button>
                @foreach ($categories as $cat)
                    <button data-filter=".cat-{{ $cat->id }}" class="th-btn style3">{{ $cat->name }}</button>
                @endforeach
            </div>
            <div class="row gy-4 filter-active">
                @forelse ($items as $item)
                    <div class="col-lg-4 col-md-6 filter-item cat-{{ $item->gallery_category_id }}">
                        <div class="gallery-card">
                            <div class="gallery-img global-img">
                                <img src="{{ media($item->image, 'img/gallery/gallery_1_1.jpg') }}" alt="{{ $item->title }}">
                                <div class="icon-btn">
                                    <a href="{{ media($item->image, 'img/gallery/gallery_1_1.jpg') }}" class="popup-image"><i class="far fa-magnifying-glass-plus"></i></a>
                                </div>
                            </div>
                            @if ($item->title)<h4 class="box-title mt-3">{{ $item->title }}</h4>@endif
                        </div>
                    </div>
                @empty
                    <p class="text-center">No gallery items yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
