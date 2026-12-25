@extends('layouts.app')

@section('title', 'Pricing - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Pricing" />

    <section class="space">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title">{{ setting('home_pricing_subtitle', 'What We Offer') }}</span>
                <h2 class="sec-title">{{ setting('home_pricing_title', 'Affordable Price Package') }}</h2>
            </div>
            <div class="row gy-4 justify-content-center">
                @forelse ($pricingPlans as $plan)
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
                                <a href="{{ route('booking.create') }}" class="th-btn style3">{{ $plan->btn_text ?: 'Choose Packages' }}</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No pricing plans available yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
    <div class="space-bottom">
        <div class="container">
            <div class="title-area text-center"><h2 class="sec-title">Frequently Asked Questions</h2></div>
            <div class="accordion" id="faqAccordion">
                @foreach ($faqs as $i => $faq)
                    <div class="accordion-card">
                        <div class="accordion-header" id="collapse-item-{{ $i }}">
                            <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $i }}">{{ $faq->question }}</button>
                        </div>
                        <div id="collapse-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body"><p class="faq-text">{{ $faq->answer }}</p></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection
