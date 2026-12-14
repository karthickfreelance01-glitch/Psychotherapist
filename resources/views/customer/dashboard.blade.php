@php
    use App\Support\DemoData;
    $user = DemoData::user();
    $sub = DemoData::subscription();
    $videos = DemoData::videos();
@endphp
@extends('layouts.dashboard', ['title' => 'Dashboard'])

@section('content')
    <div class="welcome-card mb-4" data-reveal>
        <div class="wc-3d">@include('partials.orb', ['icon' => 'fa-spa'])</div>
        <div style="max-width:620px;position:relative;z-index:2">
            <span class="badge-x plain" style="background:rgba(255,255,255,.18);color:#fff"><i class="fa-regular fa-sun"></i> Good morning</span>
            <h2 class="mt-3 mb-2">Welcome back, {{ $user['first'] }}! 👋</h2>
            <p class="mb-0">You've completed 4 sessions this week. Keep the streak going — today's recommended session is the Eye Exercises routine.</p>
            <div class="wc-meta">
                <div><small>Plan</small><strong>{{ $sub['plan'] }}</strong></div>
                <div><small>Expires on</small><strong>{{ $sub['expiry'] }}</strong></div>
                <div><small>Days left</small><strong>{{ $sub['days_left'] }} of {{ $sub['days_total'] }}</strong></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3" data-reveal><x-stat-card label="Subscription Status" value="Active" icon="fa-crown" tone="blue" trend="Since {{ $sub['start'] }}" dir="flat" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="80"><x-stat-card label="Payment Status" value="Paid" icon="fa-circle-check" tone="green" trend="₹{{ $sub['amount'] }} via UPI" dir="up" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="160"><x-stat-card label="Remaining Validity" value="{{ $sub['days_left'] }} days" icon="fa-hourglass-half" tone="violet" trend="Expires {{ $sub['expiry'] }}" dir="flat" /></div>
        <div class="col-sm-6 col-xl-3" data-reveal data-delay="240"><x-stat-card label="Doctor Support" value="Available" icon="fa-user-doctor" tone="teal" trend="1 new reply" dir="up" /></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4" data-reveal>
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Subscription validity</h5><p>{{ $sub['start'] }} – {{ $sub['expiry'] }}</p></div><x-badge status="Active" /></div>
                <div class="panel-body">
                    @include('partials.ring', ['progress' => round($sub['days_left'] / $sub['days_total'] * 100), 'value' => $sub['days_left'], 'label' => 'days remaining'])
                    <ul class="info-list mt-3">
                        <li><span>Plan</span><strong>{{ $sub['plan'] }}</strong></li>
                        <li><span>Start date</span><strong>{{ $sub['start'] }}</strong></li>
                        <li><span>Expiry date</span><strong>{{ $sub['expiry'] }}</strong></li>
                    </ul>
                    <a href="{{ route('checkout') }}" class="btn btn-soft w-100 mt-2"><i class="fa-solid fa-rotate"></i> Renew subscription</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8" data-reveal data-delay="100">
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Continue watching</h5><p>Your recommended sessions</p></div><a href="{{ route('customer.videos') }}" class="btn btn-soft btn-sm">View all</a></div>
                <div class="panel-body">
                    <div class="row g-3">
                        @foreach (array_slice($videos, 0, 3) as $v)
                            <div class="col-md-4">@include('partials.video-card', ['video' => $v, 'href' => route('customer.videos.show', $v['slug'])])</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6" data-reveal>
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Recent support requests</h5><p>Track replies from your doctor</p></div><a href="{{ route('customer.support.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus"></i> New request</a></div>
                <div class="panel-body pt-2">
                    @foreach (array_filter(DemoData::tickets(), fn ($t) => $t['customer'] === $user['name']) as $t)
                        <a href="{{ route('customer.support.show', $t['id']) }}" class="d-flex align-items-center gap-3 py-3 border-bottom text-reset">
                            <span class="icon-soft tone-teal"><i class="fa-solid fa-comment-medical"></i></span>
                            <div class="flex-grow-1 min-w-0"><strong class="d-block text-dark text-truncate" style="font-size:.92rem">{{ $t['subject'] }}</strong><small class="text-muted-x">{{ $t['id'] }} · {{ $t['date'] }}</small></div>
                            <x-badge :status="$t['status']" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-reveal data-delay="100">
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Quick actions</h5><p>Everything in one click</p></div></div>
                <div class="panel-body d-grid gap-3">
                    <a href="{{ route('customer.videos.show', 'eye-exercises-demo') }}" class="quick-link tone-blue"><span class="icon-soft"><i class="fa-solid fa-eye"></i></span><span><strong>Watch Eye Exercises Demo</strong><small>12-second guided routine</small></span><i class="fa-solid fa-arrow-right arrow"></i></a>
                    <a href="{{ route('customer.payments') }}" class="quick-link tone-violet"><span class="icon-soft"><i class="fa-solid fa-file-invoice"></i></span><span><strong>Download latest receipt</strong><small>PAY-1048 · ₹499</small></span><i class="fa-solid fa-arrow-right arrow"></i></a>
                    <a href="{{ route('customer.profile') }}" class="quick-link tone-amber"><span class="icon-soft"><i class="fa-solid fa-user-pen"></i></span><span><strong>Update your profile</strong><small>Photo, mobile and password</small></span><i class="fa-solid fa-arrow-right arrow"></i></a>
                </div>
            </div>
        </div>
    </div>
@endsection
