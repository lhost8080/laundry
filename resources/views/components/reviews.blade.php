@props(['reviews', 'title' => 'Customer Reviews'])

@if ($reviews->isNotEmpty())
    <div class="review-list mt-5">
        <h3 class="mb-4">{{ $title }}</h3>
        <div class="row gy-4">
            @foreach ($reviews as $review)
                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <div class="mb-2">
                            @for ($i = 0; $i < 5; $i++)
                                <i class="fa-{{ $i < $review->rating ? 'solid' : 'regular' }} fa-star text-warning"></i>
                            @endfor
                        </div>
                        @if ($review->title)<h5 class="mb-1">{{ $review->title }}</h5>@endif
                        <p class="mb-2">{{ $review->body }}</p>
                        <span class="text-muted small">— {{ $review->author_name ?: 'Verified Customer' }}, {{ $review->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
