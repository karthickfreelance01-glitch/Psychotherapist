<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head-assets')
    @include('partials.seo', ['seo' => ['title' => ($title ?? 'Account').' | '.config('site.name'), 'robots' => 'noindex, nofollow']])
</head>
<body>
    <div class="auth-wrap">
        <aside class="auth-art">
            @include('partials.brand')
            <div>
                <div class="scene3d">
                    <div class="scene-inner">
                        @include('partials.orb', ['icon' => $artIcon ?? 'fa-brain'])
                        <div class="float-card fc-1 tone-teal d-flex align-items-center gap-3">
                            <span class="fc-icon"><i class="fa-solid fa-user-doctor"></i></span>
                            <div><h6>Doctor support</h6><p><span class="pulse-dot me-1"></span> Replies within 24h</p></div>
                        </div>
                        <div class="float-card fc-3 tone-blue d-flex align-items-center gap-3" style="bottom:10px">
                            <span class="fc-icon"><i class="fa-solid fa-shield-halved"></i></span>
                            <div><h6>Secure account</h6><p>Encrypted &amp; private</p></div>
                        </div>
                    </div>
                </div>
                <h2 class="mt-2">{{ $artTitle ?? 'Your calm space for guided healing.' }}</h2>
                <p style="max-width:460px">{{ $artText ?? 'Guided exercise videos, personal progress and real doctor support — all in one place.' }}</p>
            </div>
            <div class="auth-quote">
                <div class="stars mb-2" style="color:#fbbf24;letter-spacing:2px">★★★★★</div>
                <p class="mb-3" style="color:#e2e8f0">“The eye exercises and breathing sessions became part of my daily routine. The doctor’s replies were thoughtful and quick.”</p>
                <div class="d-flex align-items-center gap-2"><span class="avatar avatar-sm tone-violet">AM</span><div><strong class="text-white d-block" style="font-size:.88rem">Arjun Mehta</strong><small>Member since 2026</small></div></div>
            </div>
        </aside>
        <main class="auth-form">
            <div class="auth-card" data-reveal>
                <div class="d-lg-none mb-4">@include('partials.brand')</div>
                @yield('content')
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
</body>
</html>
