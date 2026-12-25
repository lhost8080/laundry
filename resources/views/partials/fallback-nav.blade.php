{{-- Static navigation used when no dynamic "primary" menu has been seeded yet. --}}
<li class="menu-item-has-children">
    <a href="{{ url('/') }}">Home</a>
    <ul class="sub-menu">
        <li><a href="{{ url('/') }}">Laundry Services</a></li>
        <li><a href="{{ route('home.variant', 'dry-cleaning') }}">Home Dry Cleaning</a></li>
        <li><a href="{{ route('home.variant', 'laundry-dry-services') }}">Laundry &amp; Dry Services</a></li>
    </ul>
</li>
<li><a href="{{ route('about') }}">About Us</a></li>
<li class="menu-item-has-children">
    <a href="{{ route('services.index') }}">Service</a>
    <ul class="sub-menu">
        <li><a href="{{ route('services.index') }}">Service</a></li>
        <li><a href="{{ route('pricing') }}">Pricing</a></li>
    </ul>
</li>
<li class="menu-item-has-children">
    <a href="#">Pages</a>
    <ul class="sub-menu">
        <li><a href="{{ route('shop.index') }}">Shop</a></li>
        <li><a href="{{ route('team.index') }}">Team</a></li>
        <li><a href="{{ route('gallery') }}">Gallery</a></li>
        <li><a href="{{ route('faq') }}">Faq Page</a></li>
        <li><a href="{{ route('pricing') }}">Price Package</a></li>
    </ul>
</li>
<li class="menu-item-has-children">
    <a href="{{ route('blog.index') }}">Blog</a>
    <ul class="sub-menu">
        <li><a href="{{ route('blog.index') }}">Blog</a></li>
    </ul>
</li>
<li><a href="{{ route('contact') }}">Contact</a></li>
