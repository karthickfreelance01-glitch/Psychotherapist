@extends('layouts.auth', ['title' => 'Register', 'artTitle' => 'Start feeling better in just a few minutes.', 'artIcon' => 'fa-spa'])

@section('content')
    <span class="eyebrow mb-3"><span class="dot"></span> Create account</span>
    <h1>Join {{ config('site.name') }}</h1>
    <p class="text-muted-x mb-4">Free to sign up. Subscribe whenever you're ready.</p>
    <form data-demo="Account created successfully. Welcome!" data-redirect="{{ route('customer.dashboard') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Full name</label>
            <div class="input-icon"><i class="fa-regular fa-user"></i><input id="name" class="form-control" placeholder="Your full name" autocomplete="name" required></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6"><label class="form-label" for="email">Email</label><div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="email" type="email" class="form-control" placeholder="you@example.com" autocomplete="email" required></div></div>
            <div class="col-sm-6"><label class="form-label" for="mobile">Mobile</label><div class="input-icon"><i class="fa-solid fa-mobile-screen"></i><input id="mobile" type="tel" class="form-control" placeholder="98765 43210" pattern="[0-9 +]{10,15}" autocomplete="tel" required></div></div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6"><label class="form-label" for="password">Password</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password" type="password" class="form-control" placeholder="Min. 8 characters" minlength="8" autocomplete="new-password" required><button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
            <div class="col-sm-6"><label class="form-label" for="password_confirmation">Confirm</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password_confirmation" type="password" class="form-control" placeholder="Repeat password" minlength="8" autocomplete="new-password" required></div></div>
        </div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="terms" required><label class="form-check-label small" for="terms">I agree to the <a href="{{ route('legal', 'terms-and-conditions') }}">Terms</a> and <a href="{{ route('legal', 'privacy-policy') }}">Privacy Policy</a></label></div>
        <button type="submit" class="btn btn-brand btn-lg w-100">Create account <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <p class="text-center small text-muted-x mt-4 mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-semibold">Sign in</a></p>
@endsection
