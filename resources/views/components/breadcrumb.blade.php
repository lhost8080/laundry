@props(['title' => '', 'items' => []])

<div class="breadcumb-wrapper" data-bg-src="{{ media(setting('breadcrumb_bg'), 'img/bg/breadcumb-bg.jpg') }}">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">{{ $title }}</h1>
            <ul class="breadcumb-menu">
                <li><a href="{{ url('/') }}">Home</a></li>
                @foreach ($items as $label => $url)
                    @if (is_string($label))
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @else
                        <li>{{ $url }}</li>
                    @endif
                @endforeach
                <li>{{ $title }}</li>
            </ul>
        </div>
    </div>
</div>
