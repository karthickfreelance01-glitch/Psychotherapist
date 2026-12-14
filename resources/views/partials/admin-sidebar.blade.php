@php
    $groups = [
        'Main' => [
            ['admin.dashboard', 'fa-chart-pie', 'Overview', null],
        ],
        'Management' => [
            ['admin.customers*', 'fa-users', 'Customers', null],
            ['admin.plans*', 'fa-layer-group', 'Subscription Plans', null],
            ['admin.subscriptions', 'fa-crown', 'Subscriptions', null],
            ['admin.videos*', 'fa-photo-film', 'Videos', null],
            ['admin.support*', 'fa-user-doctor', 'Doctor Support', 3],
            ['admin.payments*', 'fa-credit-card', 'Payments', null],
            ['admin.reports', 'fa-chart-line', 'Revenue Reports', null],
        ],
        'Website' => [
            ['admin.content', 'fa-pen-ruler', 'Website Content', null],
            ['admin.seo', 'fa-magnifying-glass-chart', 'SEO Pages', null],
            ['admin.seo.settings', 'fa-sitemap', 'SEO Settings', null],
            ['admin.settings', 'fa-gear', 'Payment Settings', null],
        ],
    ];
@endphp
<aside class="sidebar dark" aria-label="Admin navigation">
    <div class="sidebar-head">@include('partials.brand', ['href' => route('admin.dashboard'), 'sub' => 'Admin panel'])</div>
    <nav class="sidebar-scroll">
        @foreach ($groups as $label => $items)
            <div class="nav-label">{{ $label }}</div>
            @foreach ($items as [$r, $icon, $text, $count])
                @php $active = request()->routeIs($r) && !($r === 'admin.seo' && request()->routeIs('admin.seo.settings')); @endphp
                <a href="{{ route(rtrim($r, '*')) }}" class="side-link {{ $active || ($r === 'admin.seo' && request()->routeIs('admin.seo.edit')) ? 'active' : '' }}"><i class="fa-solid {{ $icon }}"></i> {{ $text }} @if($count)<span class="count">{{ $count }}</span>@endif</a>
            @endforeach
        @endforeach
        <a href="{{ route('admin.login') }}" class="side-link mt-2"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </nav>
    <div class="sidebar-foot">
        <div class="upgrade-card">
            <h6><i class="fa-solid fa-circle-check me-1 text-success"></i> Razorpay connected</h6>
            <p class="mb-0">Test mode · Webhook active</p>
        </div>
    </div>
</aside>
