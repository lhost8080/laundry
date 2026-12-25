@extends('layouts.app')

@section('content')

    {{-- ======================= Hero Slider ======================= --}}
    <div class="th-hero-wrapper hero-1" id="hero">
        <div class="swiper th-slider hero-slider-1" id="heroSlide1" data-slider-options='{"effect":"slide"}'>
            <div class="swiper-wrapper">
                @forelse ($sliders as $slide)
                    <div class="swiper-slide">
                        <div class="hero-inner">
                            <div class="th-hero-bg" data-bg-src="{{ media($slide->image, 'img/hero/hero_bg_1_1.jpg') }}">
                                <img src="{{ theme_asset('img/hero/hero_overlay_1.png') }}" alt="Hero Image">
                                <div class="bubble"></div>
                            </div>
                            <div class="container">
                                <div class="hero-style1">
                                    <span class="sub-title style1" data-ani="slideinup" data-ani-delay="0.5s">{{ $slide->subtitle }}</span>
                                    <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.6s">{{ $slide->title }}</h1>
                                    <p class="hero-text text-white" data-ani="slideinup" data-ani-delay="0.7s">{{ $slide->text }}</p>
                                    <div class="btn-group" data-ani="slideinup" data-ani-delay="0.9s">
                                        <a href="{{ $slide->btn_url ?: route('about') }}" class="th-btn style2">{{ $slide->btn_text ?: 'Discover More' }}</a>
                                        <a href="{{ route('contact') }}" class="th-btn style5">Contact Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide">
                        <div class="hero-inner">
                            <div class="th-hero-bg" data-bg-src="{{ theme_asset('img/hero/hero_bg_1_1.jpg') }}">
                                <img src="{{ theme_asset('img/hero/hero_overlay_1.png') }}" alt="Hero Image">
                                <div class="bubble"></div>
                            </div>
                            <div class="container">
                                <div class="hero-style1">
                                    <span class="sub-title style1" data-ani="slideinup" data-ani-delay="0.5s">We Clean, You Shine</span>
                                    <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.6s">Quality Laundry Every Thread</h1>
                                    <p class="hero-text text-white" data-ani="slideinup" data-ani-delay="0.7s">Professional laundry & dry cleaning with doorstep pickup and delivery across Nigeria.</p>
                                    <div class="btn-group" data-ani="slideinup" data-ani-delay="0.9s">
                                        <a href="{{ route('about') }}" class="th-btn style2">Discover More</a>
                                        <a href="{{ route('contact') }}" class="th-btn style5">Contact Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="hero-animated-bubble">
            @for ($i = 1; $i <= 8; $i++)<img src="{{ theme_asset('img/shape/bubble_'.$i.'.png') }}" alt="Bubble">@endfor
        </div>
        <div class="icon-box">
            <button data-slider-prev="#heroSlide1" class="slider-arrow default"><i class="far fa-arrow-left"></i></button>
            <button data-slider-next="#heroSlide1" class="slider-arrow default"><i class="far fa-arrow-right"></i></button>
        </div>
    </div>

    {{-- ======================= About ======================= --}}
    <div class="about-sec overflow-hidden space-top" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 wow fadeInLeft">
                    <div class="img-box1">
                        <div class="img1"><img src="{{ media(setting('home_about_image_1'), 'img/normal/about_1.jpg') }}" alt="About"></div>
                        <div class="img2"><img src="{{ media(setting('home_about_image_2'), 'img/normal/about_2.jpg') }}" alt="About"></div>
                        <div class="th-experience jump">
                            <h3 class="experience-year"><span class="counter-number">{{ setting('home_about_years', '24') }}</span>+</h3>
                            <p class="experience-text">Years</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="ps-xl-4 wow fadeInRight">
                        <div class="title-area mb-25">
                            <span class="sub-title style1">{{ setting('home_about_subtitle', 'About Us') }}</span>
                            <h2 class="sec-title mb-20">{{ setting('home_about_title', 'Experience the Pinnacle of Laundry Excellence') }}</h2>
                            <p class="about-desc">{{ setting('home_about_text', 'From wash and fold, dry cleaning, ironing and stain removal to specialized treatments for delicate fabrics — we cover the full range of laundry services your home and business need.') }}</p>
                        </div>
                        <div class="checklist list-two-column">
                            <ul>
                                @foreach (explode('|', setting('home_about_checklist', 'Pickup and Delivery Service|Energy-Efficient Machines|Same-Day or Express Service|Folding Preferences|Hanging or Bagging Options|Satisfaction Guarantee')) as $item)
                                    <li>{{ trim($item) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="btn-group mt-30 justify-content-start">
                            <a href="{{ route('about') }}" class="th-btn">More About Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================= Feature boxes ======================= --}}
    @if ($featureBoxes->isNotEmpty())
    <div class="overflow-hidden space" id="feature-area">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                @foreach ($featureBoxes as $i => $feature)
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-item wow {{ $i % 2 ? 'fadeInDown' : 'fadeInUp' }}">
                            <div class="feature-item_icon"><img src="{{ media($feature->icon, 'img/icon/feature_1_'.($i % 3 + 1).'.svg') }}" alt="icon"></div>
                            <div class="media-body">
                                <h3 class="box-title">{{ $feature->title }}</h3>
                                <p class="feature-item_text">{{ $feature->text }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ======================= Services slider ======================= --}}
    @if ($services->isNotEmpty())
    <section class="bg-top-center space" data-bg-src="{{ theme_asset('img/bg/service_bg_1.jpg') }}">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">{{ setting('home_services_subtitle', 'Our Best Services') }}</span>
                <h2 class="sec-title">{{ setting('home_services_title', 'Our Best Laundry Services For You!') }}</h2>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider has-shadow" id="serviceSlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">
                        @foreach ($services as $service)
                            <div class="swiper-slide">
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
                        @endforeach
                    </div>
                </div>
                <button data-slider-prev="#serviceSlider1" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>
                <button data-slider-next="#serviceSlider1" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>
            </div>
        </div>
    </section>
    @endif

    {{-- ======================= Contact info ======================= --}}
    <div class="space-bottom">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-feature" data-bg-src="{{ theme_asset('img/bg/contact_info_bg_1.jpg') }}">
                        <div class="box-icon"><i class="fa-light fa-phone"></i></div>
                        <div class="media-body">
                            <span class="contact-feature_subtitle">Call Us For Service</span>
                            <h3 class="box-title"><a href="tel:{{ setting('contact_phone', '+2348000000000') }}">{{ setting('contact_phone', '+234 800 000 0000') }}</a></h3>
                            <p class="box-text">Call 24/7 anytime for our laundry servicing.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-feature" data-bg-src="{{ theme_asset('img/bg/contact_info_bg_1.jpg') }}">
                        <div class="box-icon"><i class="fa-light fa-envelope"></i></div>
                        <div class="media-body">
                            <span class="contact-feature_subtitle">Email Us Anytime For Service</span>
                            <h3 class="box-title"><a href="mailto:{{ setting('contact_email', 'hello@xlaundry.com') }}">{{ setting('contact_email', 'hello@xlaundry.com') }}</a></h3>
                            <p class="box-text">Email 24/7 anytime for our laundry servicing.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================= Why choose us ======================= --}}
    <div class="features-area position-relative overflow-hidden bg-top-center space" data-bg-src="{{ theme_asset('img/bg/why_bg_1.png') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <div class="choose-feature-area">
                        <div class="title-area mb-25">
                            <span class="sub-title style1">{{ setting('home_why_subtitle', 'Why Choose Us') }}</span>
                            <h2 class="sec-title">{{ setting('home_why_title', 'We Take Pride in Perfecting Your Clothes Laundry') }}</h2>
                            <p class="sec-text">{{ setting('home_why_text', 'We prioritize the highest standards of cleanliness and garment care. Our experienced team uses top-quality detergents and equipment to ensure your clothes are returned fresh and spotless, with hassle-free pickup and delivery.') }}</p>
                        </div>
                        <div class="checklist list-two-column why-checklist">
                            <ul>
                                @forelse ($whyChoose as $point)
                                    <li><span class="check-img"><img src="{{ theme_asset('img/icon/check.svg') }}" alt=""></span>{{ $point->title }}</li>
                                @empty
                                    @foreach (['Quality Assurance', 'Expert Handling', 'Transparent Pricing', 'Folding Preferences'] as $point)
                                        <li><span class="check-img"><img src="{{ theme_asset('img/icon/check.svg') }}" alt=""></span>{{ $point }}</li>
                                    @endforeach
                                @endforelse
                            </ul>
                        </div>
                        <div class="btn-group mt-40">
                            <a href="{{ route('contact') }}" class="th-btn style3">Make An Appointment</a>
                            <div class="about-profile">
                                <div class="about-avater"><img src="{{ theme_asset('img/shape/about-thumb_1.png') }}" alt="about"></div>
                                <div class="media-body">
                                    <h5 class="box-title mb-0">{{ setting('home_why_person', 'Alex Hamilton') }}</h5>
                                    <p class="desig mb-0">{{ setting('home_why_person_role', 'Company Director') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3">
                    <div class="video-box1">
                        <a href="{{ setting('home_why_video', 'https://www.youtube.com/watch?v=_sI_Ps7JSEk') }}" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="shape-mockup jump d-none d-xl-block" data-bottom="8%" data-right="0%"><img src="{{ theme_asset('img/shape/like.png') }}" alt="shape"></div>
    </div>

    {{-- ======================= Process ======================= --}}
    @if ($processSteps->isNotEmpty())
    <section class="position-relative overflow-hidden space-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">{{ setting('home_process_subtitle', 'Work Process') }}</span>
                <h2 class="sec-title">{{ setting('home_process_title', 'How We Work It!') }}</h2>
            </div>
            <div class="step-wrap">
                <div class="process-line"></div>
                <div class="row gy-4 justify-content-center">
                    @foreach ($processSteps as $i => $step)
                        <div class="col-xl-4 col-md-6">
                            <div class="process-card {{ $i == 1 ? 'active' : '' }}">
                                <div class="box-icon"><img src="{{ media($step->icon, 'img/icon/process_card_'.($i % 3 + 1).'.svg') }}" alt="icon"></div>
                                <div class="box-content">
                                    <div class="box-top">
                                        <p class="box-number">{{ $step->number ?: 'Step - '.str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                                        <h3 class="box-title">{{ $step->title }}</h3>
                                    </div>
                                    <p class="box-text">{{ $step->text }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ======================= CTA ======================= --}}
    <section class="cta-sec" data-pos-for=".team-area" data-sec-pos="bottom-half">
        <div class="container th-container">
            <div class="cta-area" data-overlay="title" data-opacity="9" data-bg-src="{{ theme_asset('img/bg/cta_bg_1.jpg') }}">
                <div class="row align-items-center">
                    <div class="col-xl-7 col-lg-6 mb-5 mb-lg-0">
                        <div class="title-area mb-0 text-center text-lg-start">
                            <span class="sub-title style1">{{ setting('home_cta_subtitle', 'Get Free Contact For Services') }}</span>
                            <h2 class="sec-title text-white">{{ setting('home_cta_title', 'You Get Premium Laundry Service From Us!') }}</h2>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="cta-group justify-content-lg-end justify-content-center">
                            <a href="{{ route('services.index') }}" class="th-btn style2">Get Our Services</a>
                            <a href="{{ route('contact') }}" class="th-btn style3">Contact Us Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================= Team ======================= --}}
    @if ($team->isNotEmpty())
    <section class="team-area space" data-bg-src="{{ theme_asset('img/bg/team_bg_1.jpg') }}">
        <div class="container z-index-common">
            <div class="title-area text-center">
                <span class="sub-title">{{ setting('home_team_subtitle', 'Expert Team') }}</span>
                <h2 class="sec-title">{{ setting('home_team_title', 'Our Expert Workers') }}</h2>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider has-shadow" id="teamSlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"}}}'>
                    <div class="swiper-wrapper">
                        @foreach ($team as $member)
                            <div class="swiper-slide">
                                <div class="th-team team-box">
                                    <div class="team-img">
                                        <img src="{{ media($member->photo, 'img/team/team_1_1.jpg') }}" alt="{{ $member->name }}">
                                        <div class="th-social">
                                            @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'instagram' => 'fa-instagram'] as $key => $icon)
                                                <a target="_blank" href="{{ data_get($member->socials, $key, '#') }}"><i class="fab {{ $icon }}"></i></a>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="team-content">
                                        <div class="media-body">
                                            <h3 class="box-title"><a href="{{ route('team.show', $member) }}">{{ $member->name }}</a></h3>
                                            <span class="team-desig">{{ $member->role }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <button data-slider-prev="#teamSlider1" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>
                <button data-slider-next="#teamSlider1" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>
            </div>
        </div>
    </section>
    @endif

    {{-- ======================= FAQ ======================= --}}
    @if ($faqs->isNotEmpty())
    <div class="space overflow-hidden" id="faq-sec">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-xl-6 text-center text-xl-start align-self-center">
                    <div class="title-area text-center text-xl-start">
                        <span class="sub-title style1">FAQ</span>
                        <h2 class="sec-title">{{ setting('home_faq_title', 'Frequently Asked Have Any Questions') }}</h2>
                    </div>
                    <div class="accordion" id="faqAccordion">
                        @foreach ($faqs as $i => $faq)
                            <div class="accordion-card">
                                <div class="accordion-header" id="collapse-item-{{ $i }}">
                                    <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="collapse-{{ $i }}">{{ $faq->question }}</button>
                                </div>
                                <div id="collapse-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" aria-labelledby="collapse-item-{{ $i }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body"><p class="faq-text">{{ $faq->answer }}</p></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="faq-img1 ps-xl-4">
                        <div class="img1"><img src="{{ media(setting('home_faq_image'), 'img/normal/faq_1_1.png') }}" alt="faq"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ======================= Counters ======================= --}}
    @if ($counters->isNotEmpty())
    <div class="overflow-hidden space-bottom">
        <div class="container">
            <div class="counter-card-wrap">
                @foreach ($counters as $counter)
                    <div class="counter-card">
                        <div class="media-body">
                            <h2 class="box-number"><span class="counter-number">{{ $counter->value }}</span>{{ $counter->suffix }}</h2>
                            <p class="box-text">{{ $counter->label }}</p>
                        </div>
                    </div>
                    <div class="divider"></div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ======================= Testimonials + Appointment ======================= --}}
    <section class="testi-area" id="testi-sec" data-bg-src="{{ theme_asset('img/bg/testi_bg_1.jpg') }}">
        <div class="shape-mockup" data-bottom="0" data-right="0"><img src="{{ theme_asset('img/shape/testi_img_1.png') }}" alt="shape"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <div class="testi-card-slide">
                        <div class="title-area">
                            <span class="sub-title style1">Testimonials</span>
                            <h2 class="sec-title text-white">Our Clients Feedback</h2>
                        </div>
                        <div class="swiper th-slider" id="testiSlide1" data-slider-options='{"effect":"slide"}'>
                            <div class="swiper-wrapper">
                                @forelse ($testimonials as $testi)
                                    <div class="swiper-slide">
                                        <div class="testi-card">
                                            <div class="testi-card_wrapp">
                                                <div class="testi-card_profile">
                                                    <div class="testi-card_avater global-img"><img src="{{ media($testi->avatar, 'img/testimonial/testi_1_1.jpg') }}" alt="Avatar"></div>
                                                    <div class="star-icon">
                                                        @for ($s = 1; $s <= 5; $s++)
                                                            <a href="#"><i class="fa-{{ $s <= $testi->rating ? 'solid' : 'regular' }} fa-star"></i></a>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <div class="testi-card_wrapper">
                                                    <p class="testi-card_text">“{{ $testi->content }}”</p>
                                                    <div class="testimonial-author">
                                                        <div class="testi-card_content">
                                                            <h3 class="testi-card_name">{{ $testi->name }}</h3>
                                                            <span class="testi-card_desig">{{ $testi->role }}</span>
                                                        </div>
                                                        <div class="testi-quote"><img src="{{ theme_asset('img/icon/quote.svg') }}" alt=""></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="swiper-slide">
                                        <div class="testi-card"><div class="testi-card_wrapp"><div class="testi-card_wrapper">
                                            <p class="testi-card_text">“Fast, reliable and my clothes always come back spotless. Highly recommended!”</p>
                                            <div class="testimonial-author"><div class="testi-card_content"><h3 class="testi-card_name">Happy Customer</h3><span class="testi-card_desig">Lagos</span></div>
                                            <div class="testi-quote"><img src="{{ theme_asset('img/icon/quote.svg') }}" alt=""></div></div>
                                        </div></div></div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="testi-area-wrapper">
                        <form action="{{ route('booking.store') }}" method="POST" class="testi-form input-smoke">
                            @csrf
                            <h3 class="sec-title text-center">Book An Appointment</h3>
                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif
                            <div class="row">
                                <div class="form-group col-12">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                    <i class="fal fa-user"></i>
                                </div>
                                <div class="form-group col-12">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="form-group col-12">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone Number" required>
                                    <i class="fal fa-phone"></i>
                                </div>
                                <div class="form-group col-12">
                                    <select name="service_id" class="form-select">
                                        <option value="" disabled selected hidden>Select Service</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="pickup_address" value="To be confirmed">
                                <input type="hidden" name="pickup_date" value="{{ now()->addDay()->toDateString() }}">
                                <div class="form-group col-12">
                                    <textarea name="notes" cols="30" rows="3" class="form-control" placeholder="Your Message"></textarea>
                                    <i class="fal fa-pencil"></i>
                                </div>
                                <div class="form-btn col-12">
                                    <button class="th-btn btn-fw">Appointment Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================= Pricing ======================= --}}
    @if ($pricingPlans->isNotEmpty())
    <section class="space">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">{{ setting('home_pricing_subtitle', 'What We Offer') }}</span>
                <h2 class="sec-title">{{ setting('home_pricing_title', 'Affordable Price Package') }}</h2>
            </div>
            <div class="row gy-4 justify-content-center">
                @foreach ($pricingPlans as $plan)
                    <div class="col-xl-4 col-md-6">
                        <div class="price-card {{ $plan->is_featured ? 'active' : '' }}">
                            <h3 class="box-title">{{ $plan->name }}</h3>
                            <div class="price-card_content">
                                <h4 class="price-card_price"><span class="currency">{{ setting('currency_symbol', '₦') }}</span>{{ number_format($plan->price, 0) }}</h4>
                                <p class="price-card_text">{{ $plan->description }}</p>
                                <div class="available-list">
                                    <ul>
                                        @foreach (($plan->features ?? []) as $feature)
                                            @php $unavailable = str_starts_with($feature, '-'); @endphp
                                            <li class="{{ $unavailable ? 'unavailable' : '' }}">{{ ltrim($feature, '- ') }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <a href="{{ $plan->btn_url ?: route('pricing') }}" class="th-btn style3">{{ $plan->btn_text ?: 'Choose Packages' }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ======================= Brands ======================= --}}
    @if ($partners->isNotEmpty())
    <div class="brand-area py-5 mt-1 bg-theme2">
        <div class="container th-container">
            <div class="swiper th-slider" id="brandSlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":2},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"4"},"1200":{"slidesPerView":"5"},"1400":{"slidesPerView":"6"}}}'>
                <div class="swiper-wrapper">
                    @foreach ($partners as $partner)
                        <div class="swiper-slide">
                            <div class="brand-box">
                                <a href="{{ $partner->url ?: '#' }}"><img src="{{ media($partner->logo, 'img/brand/brand_1_1.svg') }}" alt="{{ $partner->name }}"></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ======================= Blog ======================= --}}
    @if ($posts->isNotEmpty())
    <section class="overflow-hidden space" id="blog-sec" data-bg-src="{{ theme_asset('img/bg/blog_bg_1.jpg') }}">
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-end">
                <div class="col-lg">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title style1">Blog Post</span>
                        <h2 class="sec-title">{{ setting('home_blog_title', 'Latest News & Updates') }}</h2>
                    </div>
                </div>
                <div class="col-lg-auto d-none d-lg-block">
                    <div class="sec-btn"><a href="{{ route('blog.index') }}" class="th-btn">View More Post</a></div>
                </div>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider has-shadow" id="blogSlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">
                        @foreach ($posts as $post)
                            <div class="swiper-slide">
                                <div class="blog-card">
                                    <div class="blog-img"><img src="{{ media($post->image, 'img/blog/blog_1_1.jpg') }}" alt="{{ $post->title }}"></div>
                                    <div class="blog-content">
                                        <div class="blog-meta">
                                            <a href="{{ route('blog.index') }}"><i class="far fa-user"></i>By {{ optional($post->author)->name ?? setting('site_name', 'X-Laundry') }}</a>
                                            <a href="{{ route('blog.index') }}"><i class="far fa-calendar"></i>{{ optional($post->published_at)->format('d M, Y') }}</a>
                                        </div>
                                        <h3 class="box-title"><a href="{{ route('blog.show', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 48) }}</a></h3>
                                        <a href="{{ route('blog.show', $post) }}" class="th-btn border">Read More</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <button data-slider-prev="#blogSlider1" class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>
                <button data-slider-next="#blogSlider1" class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>
            </div>
        </div>
    </section>
    @endif

@endsection
