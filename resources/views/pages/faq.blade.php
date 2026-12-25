@extends('layouts.app')

@section('title', 'FAQ - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="FAQ" />

    <div class="space">
        <div class="container">
            @forelse ($faqs as $category => $group)
                @if ($category)<h3 class="mb-4">{{ $category }}</h3>@endif
                <div class="accordion mb-5" id="faqAccordion-{{ $loop->index }}">
                    @foreach ($group as $i => $faq)
                        <div class="accordion-card">
                            <div class="accordion-header" id="c-{{ $loop->parent->index }}-{{ $i }}">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->parent->index }}-{{ $i }}">{{ $faq->question }}</button>
                            </div>
                            <div id="collapse-{{ $loop->parent->index }}-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion-{{ $loop->parent->index }}">
                                <div class="accordion-body"><p class="faq-text">{{ $faq->answer }}</p></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <p class="text-center">No FAQs available yet.</p>
            @endforelse
        </div>
    </div>
@endsection
