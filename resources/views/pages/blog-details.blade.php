@extends('layouts.app')

@section('title', ($post->meta_title ?: $post->title).' - '.setting('site_name', 'X-Laundry'))
@section('meta_description', $post->meta_description ?: $post->excerpt)

@section('content')
    <x-breadcrumb :title="\Illuminate\Support\Str::limit($post->title, 40)" :items="['Blog' => route('blog.index')]" />

    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-single">
                        <div class="blog-img"><img src="{{ media($post->image, 'img/blog/blog_1_1.jpg') }}" alt="{{ $post->title }}" class="w-100"></div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a href="#"><i class="far fa-user"></i>By {{ optional($post->author)->name ?? setting('site_name') }}</a>
                                <a href="#"><i class="far fa-calendar"></i>{{ optional($post->published_at)->format('d M, Y') }}</a>
                                @if ($post->category)<a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"><i class="far fa-folder"></i>{{ $post->category->name }}</a>@endif
                            </div>
                            <h2 class="blog-title">{{ $post->title }}</h2>
                            <div class="blog-text">{!! $post->content !!}</div>
                            @if ($post->tags->isNotEmpty())
                                <div class="th-blog-bottom mt-4">
                                    <div class="tagcloud">
                                        @foreach ($post->tags as $tag)<a href="{{ route('blog.index', ['q' => $tag->name]) }}">{{ $tag->name }}</a>@endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Comments --}}
                    <div class="th-comment-form mt-5">
                        <h3 class="blog-inner-title">Leave a Comment</h3>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        <form method="POST" action="{{ route('blog.comment', $post) }}" class="row gy-3">
                            @csrf
                            <div class="col-md-6"><input type="text" name="author_name" class="form-control" placeholder="Your Name" required></div>
                            <div class="col-md-6"><input type="email" name="author_email" class="form-control" placeholder="Your Email" required></div>
                            <div class="col-12"><textarea name="body" class="form-control" rows="4" placeholder="Your Comment" required></textarea></div>
                            <div class="col-12"><button class="th-btn">Post Comment</button></div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">@include('partials.blog-sidebar')</div>
            </div>
        </div>
    </section>
@endsection
