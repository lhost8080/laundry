<aside class="sidebar-area">
    <div class="widget widget_nav_menu">
        <h3 class="widget_title">My Account</h3>
        <ul>
            <li class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"><a href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li class="{{ request()->routeIs('customer.orders') ? 'active' : '' }}"><a href="{{ route('customer.orders') }}"><i class="fa-solid fa-box"></i> My Orders</a></li>
            @if (module_enabled('wallet'))
                <li class="{{ request()->routeIs('customer.wallet') ? 'active' : '' }}"><a href="{{ route('customer.wallet') }}"><i class="fa-solid fa-wallet"></i> Wallet</a></li>
            @endif
            @if (module_enabled('subscriptions'))
                <li class="{{ request()->routeIs('customer.subscriptions') ? 'active' : '' }}"><a href="{{ route('customer.subscriptions') }}"><i class="fa-solid fa-rotate"></i> Subscriptions</a></li>
            @endif
            <li class="{{ request()->routeIs('customer.addresses') ? 'active' : '' }}"><a href="{{ route('customer.addresses') }}"><i class="fa-solid fa-location-dot"></i> Addresses</a></li>
            <li class="{{ request()->routeIs('customer.profile') ? 'active' : '' }}"><a href="{{ route('customer.profile') }}"><i class="fa-solid fa-user"></i> Profile</a></li>
            <li><a href="{{ route('booking.create') }}"><i class="fa-solid fa-calendar-check"></i> Schedule Pickup</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn btn-link p-0 text-inherit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
            </li>
        </ul>
    </div>
</aside>
