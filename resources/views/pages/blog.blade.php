@extends('layouts.app')

@section('title', 'Blog - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Blog" />

    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row gy-4">
                        @forelse ($posts as $post)
                            <div class="col-md-6">
                                <div class="blog-card">
                                    <div class="blog-img"><img src="{{ media($post->image, 'img/blog/blog_1_1.jpg') }}" alt="{{ $post->title }}"></div>
                                    <div class="blog-content">
                                        <div class="blog-meta">
                                            <a href="{{ route('blog.index') }}"><i class="far fa-user"></i>By {{ optional($post->author)->name ?? setting('site_name') }}</a>
                                            <a href="{{ route('blog.index') }}"><i class="far fa-calendar"></i>{{ optional($post->published_at)->format('d M, Y') }}</a>
                                        </div>
                                        <h3 class="box-title"><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
                                        <a href="{{ route('blog.show', $post) }}" class="th-btn border">Read More</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No posts found.</p>
                        @endforelse
                    </div>
                    <div class="mt-5">{{ $posts->links() }}</div>
                </div>
                <div class="col-lg-4">@include('partials.blog-sidebar')</div>
            </div>
        </div>
    </section>
@endsection
