@php
    $menu = [
        ['customer.dashboard', 'fa-gauge-high', 'Dashboard'],
        ['customer.subscription', 'fa-crown', 'My Subscription'],
        ['customer.videos*', 'fa-circle-play', 'Demo Videos'],
        ['customer.support*', 'fa-user-doctor', 'Doctor Support'],
        ['customer.payments*', 'fa-receipt', 'Payment History'],
        ['customer.profile', 'fa-user-gear', 'My Profile'],
    ];
@endphp
<aside class="sidebar" aria-label="Customer navigation">
    <div class="sidebar-head">@include('partials.brand', ['href' => route('customer.dashboard'), 'sub' => 'Member area'])</div>
    <nav class="sidebar-scroll">
        <div class="nav-label">Menu</div>
        @foreach ($menu as [$r, $icon, $label])
            <a href="{{ route(rtrim($r, '*')) }}" class="side-link {{ request()->routeIs($r) ? 'active' : '' }}"><i class="fa-solid {{ $icon }}"></i> {{ $label }}</a>
        @endforeach
        <div class="nav-label">Account</div>
        <a href="{{ route('home') }}" class="side-link"><i class="fa-solid fa-globe"></i> Visit website</a>
        <a href="{{ route('login') }}" class="side-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </nav>
    <div class="sidebar-foot">
        <div class="upgrade-card">
            <h6><i class="fa-solid fa-crown me-1"></i> 17 days left</h6>
            <p>Renew early to keep uninterrupted access.</p>
            <a href="{{ route('checkout') }}" class="btn btn-white btn-sm w-100">Renew ₹{{ config('site.plan.price') }}</a>
        </div>
    </div>
</aside>
