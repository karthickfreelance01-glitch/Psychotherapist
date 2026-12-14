@php $videos = array_filter(\App\Support\DemoData::videos(), fn ($v) => $v['status'] === 'Published'); @endphp
@extends('layouts.dashboard', ['title' => 'Demo Videos'])

@section('content')
    <x-page-head title="Demo Videos" text="Guided sessions available with your subscription.">
        <div class="tabs-x nav" role="tablist">
            <button class="nav-link active" type="button">All</button>
            <button class="nav-link" type="button">Free</button>
            <button class="nav-link" type="button">Premium</button>
        </div>
    </x-page-head>
    <div class="alert-x ok mb-4" data-reveal><i class="fa-solid fa-unlock"></i><div>Your subscription is <strong>active</strong> — all premium videos are unlocked until 31 Dec 2026.</div></div>
    <div class="row g-4">
        @foreach ($videos as $i => $v)
            <div class="col-sm-6 col-xl-4" data-reveal data-delay="{{ ($i % 3) * 80 }}">
                @include('partials.video-card', ['video' => $v, 'href' => route('customer.videos.show', $v['slug'])])
            </div>
        @endforeach
    </div>
@endsection
