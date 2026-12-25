<div class="th-menu-wrapper">
    <div class="th-menu-area text-center">
        <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ url('/') }}"><img src="{{ media(setting('logo'), 'img/logo.svg') }}" alt="{{ setting('site_name', 'X-Laundry') }}"></a>
        </div>
        <div class="th-mobile-menu">
            <ul>
                @if ($primaryMenu && $primaryMenu->items->isNotEmpty())
                    @include('partials.menu-items', ['items' => $primaryMenu->items])
                @else
                    @include('partials.fallback-nav')
                @endif
            </ul>
        </div>
    </div>
</div>
