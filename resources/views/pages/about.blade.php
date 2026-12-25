@extends('layouts.app')

@section('title', 'About Us - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="About Us" />

    {{-- About intro --}}
    <div class="overflow-hidden space" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 mb-40 mb-xl-0">
                    <div class="img-box2">
                        <div class="img1"><img src="{{ media(setting('about_page_image_1'), 'img/normal/about_2_1.jpg') }}" alt="About"></div>
                        <div class="img2"><img src="{{ media(setting('about_page_image_2'), 'img/normal/about_2_2.jpg') }}" alt="Image"></div>
                        <div class="about-shape-1"></div>
                        <div class="about-shape-2"></div>
                        <div class="about-big"><h3 class="about-big_text">DRY CLEANING</h3></div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="ps-xl-5 wow fadeInRight">
                        <div class="title-area mb-25">
                            <span class="sub-title style1">About Us</span>
                            <h2 class="sec-title mb-20">{{ setting('about_page_title', 'Revitalize Your Wardrobe, Refresh Your Style') }}</h2>
                            <blockquote class="about-blockquote">{{ setting('about_page_quote', 'We prioritize the highest standards of cleanliness and garment care, returning your clothes fresh and spotless every single time.') }}</blockquote>
                            <p class="about-desc">{{ setting('home_about_text') }}</p>
                        </div>
                        <div class="checklist list-two-column">
                            <ul>
                                @foreach (explode('|', setting('home_about_checklist', 'Pickup and Delivery Service|Energy-Efficient Machines|Same-Day or Express Service|Folding Preferences|Hanging or Bagging Options|Satisfaction Guarantee')) as $item)
                                    <li>{{ trim($item) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="btn-group mt-30 justify-content-start">
                            <a href="{{ route('contact') }}" class="th-btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Process --}}
    @if ($processSteps->isNotEmpty())
    <section class="position-relative overflow-hidden space-bottom">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">Work Process</span>
                <h2 class="sec-title">How We Work It!</h2>
            </div>
            <div class="step-wrap">
                <div class="process-line"></div>
                <div class="row gy-4 justify-content-center">
                    @foreach ($processSteps as $i => $step)
                        <div class="col-xl-4 col-md-6">
                            <div class="process-card {{ $i == 1 ? 'active' : '' }}">
                                <div class="box-icon"><img src="{{ media($step->icon, 'img/icon/process_card_1.svg') }}" alt="icon"></div>
                                <div class="box-content">
                                    <div class="box-top">
                                        <p class="box-number">{{ $step->number }}</p>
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

    {{-- Counters --}}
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

    {{-- Team --}}
    @if ($team->isNotEmpty())
    <section class="team-area space" data-bg-src="{{ theme_asset('img/bg/team_bg_1.jpg') }}">
        <div class="container z-index-common">
            <div class="title-area text-center">
                <span class="sub-title">Expert Team</span>
                <h2 class="sec-title">Our Expert Workers</h2>
            </div>
            <div class="row gy-4 justify-content-center">
                @foreach ($team as $member)
                    <div class="col-xl-3 col-md-6">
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
    </section>
    @endif
@endsection
