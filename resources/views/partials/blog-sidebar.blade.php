<aside class="sidebar-area">
    <div class="widget widget_search">
        <h3 class="widget_title">Search</h3>
        <form class="search-form" method="GET" action="{{ route('blog.index') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search...">
            <button type="submit"><i class="far fa-search"></i></button>
        </form>
    </div>
    <div class="widget widget_categories">
        <h3 class="widget_title">Categories</h3>
        <ul>
            @foreach ($categories as $cat)
                <li><a href="{{ route('blog.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a><span>({{ $cat->posts_count }})</span></li>
            @endforeach
        </ul>
    </div>
    <div class="widget">
        <h3 class="widget_title">Recent Posts</h3>
        <div class="recent-post-wrap">
            @foreach ($recentPosts as $rp)
                <div class="recent-post">
                    <div class="media-img"><a href="{{ route('blog.show', $rp) }}"><img src="{{ media($rp->image, 'img/blog/recent-post-1-1.jpg') }}" alt="{{ $rp->title }}"></a></div>
                    <div class="media-body">
                        <div class="recent-post-meta"><a href="{{ route('blog.show', $rp) }}"><i class="far fa-calendar"></i>{{ optional($rp->published_at)->format('d M, Y') }}</a></div>
                        <h4 class="post-title"><a class="text-inherit" href="{{ route('blog.show', $rp) }}">{{ \Illuminate\Support\Str::limit($rp->title, 40) }}</a></h4>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @if ($tags->isNotEmpty())
    <div class="widget widget_tag_cloud">
        <h3 class="widget_title">Tags</h3>
        <div class="tagcloud">
            @foreach ($tags as $tag)
                <a href="{{ route('blog.index', ['q' => $tag->name]) }}">{{ $tag->name }}</a>
            @endforeach
        </div>
    </div>
    @endif
</aside>
