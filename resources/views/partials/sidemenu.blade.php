@php $recentPosts = \App\Models\Post::published()->latestFirst()->limit(2)->get(); @endphp
<div class="sidemenu-wrapper sidemenu-info">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
        <div class="widget">
            <div class="th-widget-about">
                <div class="about-logo">
                    <a href="{{ url('/') }}"><img src="{{ media(setting('logo'), 'img/logo.svg') }}" alt="{{ setting('site_name', 'X-Laundry') }}"></a>
                </div>
                <p class="about-text">{{ setting('about_short', 'X-Laundry delivers professional laundry, dry cleaning, and doorstep pickup & delivery across Nigeria — clean clothes, zero stress.') }}</p>
                <div class="th-social">
                    @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'linkedin' => 'fa-linkedin-in', 'whatsapp' => 'fa-whatsapp'] as $key => $icon)
                        @if ($url = setting('social_'.$key))
                            <a href="{{ $url }}"><i class="fab {{ $icon }}"></i></a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @if ($recentPosts->isNotEmpty())
            <div class="widget">
                <h3 class="widget_title">Recent Posts</h3>
                <div class="recent-post-wrap">
                    @foreach ($recentPosts as $post)
                        <div class="recent-post">
                            <div class="media-img">
                                <a href="{{ route('blog.show', $post) }}"><img src="{{ media($post->image, 'img/blog/recent-post-1-1.jpg') }}" alt="{{ $post->title }}"></a>
                            </div>
                            <div class="media-body">
                                <div class="recent-post-meta">
                                    <a href="{{ route('blog.show', $post) }}"><i class="far fa-calendar"></i>{{ optional($post->published_at)->format('d M, Y') }}</a>
                                </div>
                                <h4 class="post-title"><a class="text-inherit" href="{{ route('blog.show', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</a></h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="widget">
            <h3 class="widget_title">Contact Us</h3>
            <div class="th-widget-contact">
                <div class="info-box">
                    <div class="info-box_icon"><i class="fas fa-location-dot"></i></div>
                    <p class="info-box_text">{{ setting('contact_address', 'Lagos, Nigeria') }}</p>
                </div>
                <div class="info-box">
                    <div class="info-box_icon"><i class="fas fa-phone"></i></div>
                    <p class="info-box_text">
                        <a href="tel:{{ setting('contact_phone', '+2348000000000') }}" class="info-box_link">{{ setting('contact_phone', '+234 800 000 0000') }}</a>
                    </p>
                </div>
                <div class="info-box">
                    <div class="info-box_icon"><i class="fas fa-envelope"></i></div>
                    <p class="info-box_text">
                        <a href="mailto:{{ setting('contact_email', 'hello@xlaundry.com') }}" class="info-box_link">{{ setting('contact_email', 'hello@xlaundry.com') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="popup-search-box">
    <button class="searchClose"><i class="fal fa-times"></i></button>
    <form action="{{ route('search') }}">
        <input type="text" name="q" placeholder="What are you looking for?">
        <button type="submit"><i class="fal fa-search"></i></button>
    </form>
</div>
