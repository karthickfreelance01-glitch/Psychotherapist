@extends('layouts.auth', ['title' => 'Login'])

@section('content')
    <span class="eyebrow mb-3"><span class="dot"></span> Welcome back</span>
    <h1>Sign in to your account</h1>
    <p class="text-muted-x mb-4">Continue your wellness journey where you left off.</p>
    <form data-demo="Login successful. Redirecting to your dashboard…" data-redirect="{{ route('customer.dashboard') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="email" type="email" class="form-control" placeholder="you@example.com" autocomplete="email" required></div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between"><label class="form-label" for="password">Password</label><a href="{{ route('password.request') }}" class="small fw-semibold">Forgot password?</a></div>
            <div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password" type="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required><button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div>
        </div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="remember"><label class="form-check-label small" for="remember">Keep me signed in</label></div>
        <button type="submit" class="btn btn-brand btn-lg w-100">Sign in <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <div class="divider">New to {{ config('site.name') }}?</div>
    <a href="{{ route('register') }}" class="btn btn-white btn-lg w-100">Create a free account</a>
    <p class="text-center small text-muted-x mt-4 mb-0">Are you an administrator? <a href="{{ route('admin.login') }}" class="fw-semibold">Admin login</a></p>
@endsection
