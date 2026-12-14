@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About Us'],
        ['route' => 'how-it-works', 'label' => 'How It Works'],
        ['route' => 'demo', 'label' => 'Demo Video'],
        ['route' => 'plans', 'label' => 'Plans'],
        ['route' => 'contact', 'label' => 'Contact Us'],
    ];
@endphp
<header class="site-nav">
    <nav class="navbar navbar-expand-xl container" aria-label="Main navigation">
        @include('partials.brand')

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                @foreach ($links as $link)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($link['route']) ? 'active' : '' }}" href="{{ route($link['route']) }}" @if(request()->routeIs($link['route'])) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="nav-actions d-flex align-items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-x"><i class="fa-regular fa-user"></i> Login</a>
                <a href="{{ route('register') }}" class="btn btn-soft d-xl-none">Register</a>
                <a href="{{ route('checkout') }}" class="btn btn-brand">Subscribe Now <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </nav>
</header>
