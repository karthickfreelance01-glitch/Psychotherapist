@php
    $isAdmin = ($area ?? 'customer') === 'admin';
    $user = \App\Support\DemoData::user();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head-assets')
    @include('partials.seo', ['seo' => ['title' => ($title ?? 'Dashboard').' | '.config('site.name').($isAdmin ? ' Admin' : ''), 'robots' => 'noindex, nofollow']])
</head>
<body class="app-body">
    @include($isAdmin ? 'partials.admin-sidebar' : 'partials.customer-sidebar')
    <div class="sidebar-backdrop"></div>

    <div class="main">
        <header class="topbar">
            <button class="top-icon sidebar-toggle" type="button" data-sidebar-toggle aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
            <form class="search" role="search" onsubmit="return false">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" placeholder="{{ $isAdmin ? 'Search customers, payments, tickets…' : 'Search videos, payments…' }}" aria-label="Search">
            </form>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="top-icon d-none d-sm-grid" title="View website" aria-label="View website"><i class="fa-solid fa-globe"></i></a>
                <div class="dropdown">
                    <button class="top-icon" data-bs-toggle="dropdown" aria-label="Notifications"><i class="fa-regular fa-bell"></i><span class="dot"></span></button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width:300px;border-radius:16px">
                        <div class="px-2 py-1 fw-bold font-head text-dark">Notifications</div>
                        @foreach ($isAdmin
                            ? [['fa-indian-rupee-sign', 'green', 'New payment ₹499 from Priya Sharma', '2 min ago'], ['fa-headset', 'amber', 'New support request SR-317', '1 hour ago'], ['fa-user-plus', 'blue', 'Kavya Nair registered', '3 hours ago']]
                            : [['fa-user-doctor', 'teal', 'Dr. Ananya replied to SR-318', '1 hour ago'], ['fa-circle-play', 'blue', 'New video: Sleep Wind-Down Routine', 'Yesterday'], ['fa-crown', 'violet', '17 days left in your plan', 'Today']] as [$ic, $tone, $msg, $time])
                            <a class="dropdown-item d-flex gap-2 rounded-3 py-2 text-wrap" href="#"><span class="icon-soft tone-{{ $tone }}" style="width:36px;height:36px;font-size:.85rem"><i class="fa-solid {{ $ic }}"></i></span><span><span class="d-block small fw-semibold text-dark">{{ $msg }}</span><small class="text-muted-x">{{ $time }}</small></span></a>
                        @endforeach
                    </div>
                </div>
                <div class="dropdown">
                    <a href="#" class="user-chip" data-bs-toggle="dropdown" aria-label="Account menu">
                        <span class="avatar tone-{{ $isAdmin ? 'indigo' : 'blue' }}">{{ $isAdmin ? 'AD' : $user['initials'] }}</span>
                        <span class="uc-text"><strong>{{ $isAdmin ? 'Admin' : $user['name'] }}</strong><small>{{ $isAdmin ? 'Super Administrator' : 'Premium member' }}</small></span>
                        <i class="fa-solid fa-chevron-down small text-muted-x uc-text"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:14px">
                        @unless ($isAdmin)
                            <li><a class="dropdown-item rounded-3" href="{{ route('customer.profile') }}"><i class="fa-regular fa-user me-2"></i>My profile</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('customer.subscription') }}"><i class="fa-solid fa-crown me-2"></i>Subscription</a></li>
                        @else
                            <li><a class="dropdown-item rounded-3" href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear me-2"></i>Settings</a></li>
                        @endunless
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-3 text-danger" href="{{ $isAdmin ? route('admin.login') : route('login') }}"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="content">
            @yield('content')
        </div>

        <footer class="app-footer">
            <span>&copy; {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</span>
            <span><i class="fa-solid fa-lock me-1"></i> Secure session</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('vendor')
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
    @stack('scripts')
</body>
</html>
