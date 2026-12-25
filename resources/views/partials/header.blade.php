<header class="th-header header-layout1">
    <div class="header-top">
        <div class="container th-container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-auto d-none d-md-block">
                    <div class="header-links style2">
                        <p class="header-notice text-theme">{{ setting('header_notice', 'Welcome to X-Laundry Service & Dry Cleaning') }}</p>
                        <ul>
                            <li><i class="fa-solid fa-phone"></i>Phone:<a href="tel:{{ setting('contact_phone', '+2348000000000') }}">{{ setting('contact_phone', '+234 800 000 0000') }}</a></li>
                            <li><i class="fa-solid fa-envelope"></i>Email:<a href="mailto:{{ setting('contact_email', 'hello@xlaundry.com') }}">{{ setting('contact_email', 'hello@xlaundry.com') }}</a></li>
                            <li class="d-none d-xl-inline-block"><i class="fa-solid fa-clock"></i>Opening Hours:
                                <span>{{ setting('opening_hours', 'Monday to Saturday (9:00 AM - 8:00 PM)') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="social-links">
                        <span class="social-title">Follow Us On:</span>
                        @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'linkedin' => 'fa-linkedin-in', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube'] as $key => $icon)
                            @if ($url = setting('social_'.$key))
                                <a href="{{ $url }}"><i class="fab {{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrapper">
        <div class="container th-container">
            <div class="menu-area">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ url('/') }}"><img src="{{ media(setting('logo'), 'img/logo.svg') }}" alt="{{ setting('site_name', 'X-Laundry') }}"></a>
                        </div>
                    </div>
                    <div class="col-auto me-lg-auto">
                        <nav class="main-menu d-none d-lg-inline-block">
                            <ul>
                                @if ($primaryMenu && $primaryMenu->items->isNotEmpty())
                                    @include('partials.menu-items', ['items' => $primaryMenu->items])
                                @else
                                    @include('partials.fallback-nav')
                                @endif
                            </ul>
                        </nav>
                        <button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button">
                            <button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>
                            <a href="#" class="icon-btn sideMenuToggler d-none d-lg-block"><i class="far fa-bars"></i></a>
                            <a href="{{ route('booking.create') }}" class="th-btn style4 th-radius">{{ setting('header_cta_text', 'Schedule A Pickup') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
