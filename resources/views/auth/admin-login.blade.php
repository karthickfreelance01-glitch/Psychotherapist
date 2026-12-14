@extends('layouts.auth', ['title' => 'Admin Login', 'artTitle' => 'Admin control centre.', 'artText' => 'Manage customers, subscriptions, payments, videos, website content and SEO from one secure dashboard.', 'artIcon' => 'fa-user-shield'])

@section('content')
    <span class="eyebrow mb-3"><span class="dot"></span> Administrator</span>
    <h1>Admin sign in</h1>
    <p class="text-muted-x mb-4">Restricted area. Authorised staff only.</p>
    <form data-demo="Welcome back, Admin." data-redirect="{{ route('admin.dashboard') }}" novalidate>
        @csrf
        <div class="mb-3"><label class="form-label" for="email">Admin email</label><div class="input-icon"><i class="fa-solid fa-user-shield"></i><input id="email" type="email" class="form-control" placeholder="admin@psychotherapist.in" required></div></div>
        <div class="mb-4"><label class="form-label" for="password">Password</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="password" type="password" class="form-control" placeholder="••••••••" required><button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
        <button type="submit" class="btn btn-brand btn-lg w-100">Sign in to admin <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <a href="{{ route('home') }}" class="btn btn-outline-x w-100 mt-3"><i class="fa-solid fa-arrow-left"></i> Back to website</a>
@endsection
