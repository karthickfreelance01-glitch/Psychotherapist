<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head-assets')
    @include('partials.seo')
    @stack('head')
</head>
<body>
    @include('partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <button class="back-top" type="button" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
    @stack('scripts')
</body>
</html>
