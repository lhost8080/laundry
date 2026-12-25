<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ setting('site_name', 'X-Laundry') }}</title>
    <link rel="icon" href="{{ theme_asset('img/favicons/favicon-32x32.png') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/fontawesome.min.css') }}">
    <style>
        :root{--xl:#0d6efd;--xl-dark:#0b1a3a;}
        body{background:#f4f6fb;font-family:'DM Sans',system-ui,sans-serif;}
        .xl-sidebar{position:fixed;top:0;left:0;bottom:0;width:260px;background:var(--xl-dark);color:#cdd6ea;overflow-y:auto;transition:.2s;z-index:1040;}
        .xl-sidebar .brand{padding:18px 20px;font-size:20px;font-weight:700;color:#fff;border-bottom:1px solid rgba(255,255,255,.08);}
        .xl-sidebar .brand span{color:#4da3ff;}
        .xl-sidebar .nav-label{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#6b7aa0;padding:16px 20px 6px;}
        .xl-sidebar a{display:flex;align-items:center;gap:10px;padding:9px 20px;color:#cdd6ea;text-decoration:none;font-size:14px;}
        .xl-sidebar a:hover,.xl-sidebar a.active{background:rgba(77,163,255,.12);color:#fff;border-left:3px solid #4da3ff;padding-left:17px;}
        .xl-sidebar a i{width:18px;text-align:center;}
        .xl-main{margin-left:260px;transition:.2s;}
        .xl-topbar{background:#fff;padding:12px 24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(0,0,0,.05);position:sticky;top:0;z-index:1030;}
        .xl-content{padding:24px;}
        .xl-card{background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:20px;}
        .stat-card{border-radius:12px;padding:20px;color:#fff;}
        .table thead th{font-size:13px;text-transform:uppercase;letter-spacing:.03em;color:#6b7aa0;}
        @media(max-width:991px){.xl-sidebar{left:-260px;}.xl-sidebar.open{left:0;}.xl-main{margin-left:0;}}
    </style>
    @stack('styles')
</head>
<body>
    @php
        $nav = [
            ['Dashboard','admin.dashboard','fa-gauge',null],
        ];
    @endphp
    <aside class="xl-sidebar" id="xlSidebar">
        <div class="brand">X<span>-Laundry</span></div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>

        <div class="nav-label">Operations</div>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fa-solid fa-box"></i> Orders</a>
        <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fa-solid fa-credit-card"></i> Payments</a>
        @if (module_enabled('branches'))
            <a href="{{ route('admin.branches.index') }}" class="{{ request()->routeIs('admin.branches.*') ? 'active' : '' }}"><i class="fa-solid fa-code-branch"></i> Branches</a>
        @endif
        <a href="{{ route('admin.delivery-zones.index') }}" class="{{ request()->routeIs('admin.delivery-zones.*') ? 'active' : '' }}"><i class="fa-solid fa-map-location-dot"></i> Delivery Zones</a>
        <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="fa-solid fa-star"></i> Reviews</a>
        @if (module_enabled('subscriptions'))
            <a href="{{ route('admin.subscriptions.index') }}" class="{{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}"><i class="fa-solid fa-rotate"></i> Subscriptions</a>
        @endif

        <div class="nav-label">Content</div>
        @foreach ([
            'sliders' => ['Hero Slides','fa-images'],
            'services' => ['Services','fa-shirt'],
            'service-categories' => ['Service Categories','fa-layer-group'],
            'pricing-plans' => ['Pricing Plans','fa-tags'],
            'features' => ['Features / Why Us','fa-star'],
            'process-steps' => ['Process Steps','fa-list-ol'],
            'counters' => ['Counters','fa-chart-simple'],
            'team' => ['Team','fa-users'],
            'testimonials' => ['Testimonials','fa-quote-right'],
            'faqs' => ['FAQs','fa-circle-question'],
            'galleries' => ['Gallery','fa-photo-film'],
            'partners' => ['Partners','fa-handshake'],
        ] as $key => [$label,$icon])
            <a href="{{ route('admin.'.$key.'.index') }}" class="{{ request()->routeIs('admin.'.$key.'.*') ? 'active' : '' }}"><i class="fa-solid {{ $icon }}"></i> {{ $label }}</a>
        @endforeach

        <div class="nav-label">Blog & Pages</div>
        <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper"></i> Blog Posts</a>
        <a href="{{ route('admin.blog-categories.index') }}" class="{{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}"><i class="fa-solid fa-folder"></i> Blog Categories</a>
        <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> Pages</a>
        <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}"><i class="fa-solid fa-bars"></i> Menus</a>

        @if (module_enabled('shop'))
            <div class="nav-label">Shop</div>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fa-solid fa-box-open"></i> Products</a>
            <a href="{{ route('admin.product-categories.index') }}" class="{{ request()->routeIs('admin.product-categories.*') ? 'active' : '' }}"><i class="fa-solid fa-tags"></i> Product Categories</a>
            <a href="{{ route('admin.shop-orders.index') }}" class="{{ request()->routeIs('admin.shop-orders.*') ? 'active' : '' }}"><i class="fa-solid fa-bag-shopping"></i> Shop Orders</a>
        @endif

        @if (module_enabled('inventory'))
            <div class="nav-label">Inventory</div>
            <a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}"><i class="fa-solid fa-warehouse"></i> Stock Items</a>
            <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}"><i class="fa-solid fa-truck"></i> Suppliers</a>
        @endif

        @if (module_enabled('crm'))
            <div class="nav-label">CRM</div>
            <a href="{{ route('admin.leads.index') }}" class="{{ request()->routeIs('admin.leads.*') ? 'active' : '' }}"><i class="fa-solid fa-user-plus"></i> Leads</a>
            <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}"><i class="fa-solid fa-triangle-exclamation"></i> Complaints</a>
        @endif

        <div class="nav-label">Engagement</div>
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><i class="fa-solid fa-envelope"></i> Messages</a>
        <a href="{{ route('admin.subscribers.index') }}" class="{{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}"><i class="fa-solid fa-paper-plane"></i> Subscribers</a>

        <div class="nav-label">System</div>
        <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Settings</a>
        <a href="{{ route('admin.modules.index') }}" class="{{ request()->routeIs('admin.modules.*') ? 'active' : '' }}"><i class="fa-solid fa-toggle-on"></i> Modules</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fa-solid fa-user-shield"></i> Users & Staff</a>
        <a href="{{ url('/') }}" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a>
    </aside>

    <div class="xl-main">
        <div class="xl-topbar">
            <button class="btn btn-light d-lg-none" onclick="document.getElementById('xlSidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
            <h5 class="mb-0">@yield('page_title', 'Dashboard')</h5>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown"><i class="fa-solid fa-user-circle"></i> {{ auth()->user()->name }}</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank">View Site</a></li>
                    <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Logout</button></form></li>
                </ul>
            </div>
        </div>
        <div class="xl-content">
            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </div>

    <script src="{{ theme_asset('js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ theme_asset('js/bootstrap.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
