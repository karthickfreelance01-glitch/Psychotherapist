@extends('layouts.auth', ['title' => 'Forgot Password', 'artTitle' => 'Locked out? We will get you back in.', 'artIcon' => 'fa-key'])

@section('content')
    <div class="icon-3d tone-blue mb-4"><i class="fa-solid fa-key"></i></div>
    <h1>Forgot your password?</h1>
    <p class="text-muted-x mb-4">Enter your registered email and we'll send you a secure link to reset your password.</p>
    <form data-demo="Password reset link sent to your email." data-redirect="{{ route('password.reset') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label class="form-label" for="email">Email address</label>
            <div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="email" type="email" class="form-control" placeholder="you@example.com" required></div>
        </div>
        <button type="submit" class="btn btn-brand btn-lg w-100">Send reset link <i class="fa-solid fa-paper-plane"></i></button>
    </form>
    <a href="{{ route('login') }}" class="btn btn-outline-x w-100 mt-3"><i class="fa-solid fa-arrow-left"></i> Back to sign in</a>
@endsection
