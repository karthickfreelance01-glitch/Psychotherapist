@php $others = array_filter(\App\Support\DemoData::videos(), fn ($v) => $v['slug'] !== $video['slug'] && $v['status'] === 'Published'); @endphp
@extends('layouts.dashboard', ['title' => $video['title']])

@section('content')
    <x-page-head :title="$video['title']" :back-url="route('customer.videos')" back-label="Demo Videos" crumb="Watch" />
    <div class="row g-4">
        <div class="col-xl-8" data-reveal>
            <div class="panel">
                <div class="panel-body">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5">
                            <div class="video-frame is-visible" style="transform:none;max-width:300px">@include('partials.player', ['video' => $video, 'id' => 'player-'.$video['slug']])</div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex gap-2 mb-3"><x-badge :status="$video['access']" /><span class="badge-x muted plain"><i class="fa-regular fa-clock"></i> {{ $video['duration'] }}</span><span class="badge-x muted plain">{{ $video['category'] }}</span></div>
                            <h2 class="h3">{{ $video['title'] }}</h2>
                            <p class="text-muted-x">{{ $video['text'] }}</p>
                            <h6 class="mt-4">How to practise</h6>
                            <ul class="check-list">
                                <li><i class="fa-solid fa-check"></i> Sit comfortably with your back straight and shoulders relaxed.</li>
                                <li><i class="fa-solid fa-check"></i> Follow the on-screen guidance at a slow, steady pace.</li>
                                <li><i class="fa-solid fa-check"></i> Repeat 2–3 times a day for best results.</li>
                            </ul>
                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-soft" data-toast="Marked as completed. Great job!"><i class="fa-solid fa-circle-check"></i> Mark as completed</button>
                                <a href="{{ route('customer.support.create') }}" class="btn btn-outline-x"><i class="fa-solid fa-user-doctor"></i> Ask the doctor</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4" data-reveal data-delay="100">
            <div class="panel">
                <div class="panel-head"><h5>Up next</h5></div>
                <div class="panel-body pt-2">
                    @foreach ($others as $o)
                        <a href="{{ route('customer.videos.show', $o['slug']) }}" class="d-flex gap-3 align-items-center py-2 text-reset tone-{{ $o['tone'] }}">
                            @include('partials.video-thumb', ['video' => $o])
                            <span class="min-w-0"><strong class="d-block text-dark text-truncate" style="font-size:.9rem">{{ $o['title'] }}</strong><small class="text-muted-x">{{ $o['category'] }} · {{ $o['duration'] }}</small></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
