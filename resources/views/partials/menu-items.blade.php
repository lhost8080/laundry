{{-- Recursively renders nested navigation matching the Laun template markup. --}}
@foreach ($items as $item)
    @php $children = $item->children; @endphp
    <li class="{{ $children->isNotEmpty() ? 'menu-item-has-children' : '' }}">
        <a href="{{ $item->resolvedUrl() }}" target="{{ $item->target }}">{{ $item->label }}</a>
        @if ($children->isNotEmpty())
            <ul class="sub-menu">
                @include('partials.menu-items', ['items' => $children])
            </ul>
        @endif
    </li>
@endforeach
