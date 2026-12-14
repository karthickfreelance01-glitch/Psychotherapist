@extends('layouts.auth', ['title' => 'Reset Password', 'artTitle' => 'Choose a strong new password.', 'artIcon' => 'fa-shield-halved'])

@section('content')
    <div class="icon-3d tone-violet mb-4"><i class="fa-solid fa-lock-open"></i></div>
    <h1>Set a new password</h1>
    <p class="text-muted-x mb-4">Your new password must be at least 8 characters long.</p>
    <form data-demo="Password updated. Please sign in." data-redirect="{{ route('login') }}" novalidate>
        @csrf
        <div class="mb-3"><label class="form-label" for="email">Email address</label><div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="email" type="email" class="form-control" value="priya.sharma@example.com" required></div></div>
        <div class="mb-3"><label class="form-label" for="password">New password</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password" type="password" class="form-control" minlength="8" placeholder="Min. 8 characters" required><button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
        <div class="mb-4"><label class="form-label" for="password_confirmation">Confirm password</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password_confirmation" type="password" class="form-control" minlength="8" placeholder="Repeat password" required></div></div>
        <button type="submit" class="btn btn-brand btn-lg w-100">Reset password <i class="fa-solid fa-check"></i></button>
    </form>
@endsection
