<footer class="footer-wrapper footer-layout1" data-bg-src="{{ media(setting('footer_bg'), 'img/bg/footer_bg_1.jpg') }}">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-6 col-xl-4">
                    <div class="widget footer-widget">
                        <div class="th-widget-about">
                            <div class="about-logo">
                                <a href="{{ url('/') }}"><img src="{{ media(setting('logo_white'), 'img/logo-white.svg') }}" alt="{{ setting('site_name', 'X-Laundry') }}"></a>
                            </div>
                            <p class="about-text">{{ setting('footer_about', 'Begin by scheduling your laundry service. Choose from our convenient options — any visible stains are pre-treated to ensure a spotless finish.') }}</p>
                            <div class="footer-info-wrapper">
                                <div class="footer-info">
                                    <div class="footer-info_icon"><i class="fa-sharp fa-solid fa-phone"></i></div>
                                    <a class="text-inherit" href="tel:{{ setting('contact_phone', '+2348000000000') }}">{{ setting('contact_phone', '+234 800 000 0000') }}</a>
                                </div>
                                <div class="footer-info">
                                    <div class="footer-info_icon"><i class="fas fa-envelope"></i></div>
                                    <a class="text-inherit" href="mailto:{{ setting('contact_email', 'hello@xlaundry.com') }}">{{ setting('contact_email', 'hello@xlaundry.com') }}</a>
                                </div>
                                <div class="footer-info">
                                    <div class="footer-info_icon"><i class="fa-solid fa-clock"></i></div>
                                    <span>{{ setting('opening_hours', 'Monday to Saturday: 9AM - 8PM') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">{{ setting('footer_services_title', 'Our Services') }}</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu style2">
                                @if ($footerServicesMenu && $footerServicesMenu->items->isNotEmpty())
                                    @foreach ($footerServicesMenu->items as $item)
                                        <li><a href="{{ $item->resolvedUrl() }}">{{ $item->label }}</a></li>
                                    @endforeach
                                @else
                                    @foreach (\App\Models\Service::active()->ordered()->limit(11)->get() as $service)
                                        <li><a href="{{ route('services.show', $service) }}">{{ $service->title }}</a></li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <div class="newsletter-widget style2">
                            <h4 class="box-title text-white">{{ setting('newsletter_title', 'Sign Up For Newsletter') }}</h4>
                            <div class="footer-search-contact mt-25">
                                <form method="POST" action="{{ route('subscribe') }}">
                                    @csrf
                                    <input class="form-control" type="email" name="email" placeholder="Enter your email" required>
                                    <div class="footer-btn mt-10">
                                        <button type="submit" class="th-btn style2 btn-fw">Subscribe Now</button>
                                    </div>
                                    <div class="form-group mt-20">
                                        <input type="checkbox" id="footer-agree" required>
                                        <label for="footer-agree">I agree to all terms and policies</label>
                                    </div>
                                </form>
                                @if (session('subscribed'))
                                    <p class="text-white mt-2 mb-0"><i class="fas fa-check-circle"></i> {{ session('subscribed') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row gy-2 align-items-center">
                <div class="col-md-6">
                    <p class="copyright-text">Copyright <i class="fal fa-copyright"></i> {{ date('Y') }} <a href="{{ url('/') }}">{{ setting('site_name', 'X-Laundry') }}</a>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="th-social">
                        @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'linkedin' => 'fa-linkedin-in', 'whatsapp' => 'fa-whatsapp'] as $key => $icon)
                            @if ($url = setting('social_'.$key))
                                <a href="{{ $url }}"><i class="fab {{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="animation-bubble">
        @for ($i = 1; $i <= 10; $i++)<div class="bubble-{{ $i }}"></div>@endfor
    </div>
    <div class="shape-mockup jump d-none d-xl-block" data-bottom="0%" data-left="0%"><img src="{{ theme_asset('img/shape/footer_shape_1.png') }}" alt="shape"></div>
    <div class="shape-mockup jump d-none d-xl-block" data-bottom="0%" data-right="0%"><img src="{{ theme_asset('img/shape/footer_shape_2.png') }}" alt="shape"></div>
</footer>
