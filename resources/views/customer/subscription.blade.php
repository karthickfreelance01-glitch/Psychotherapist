@php
    use App\Support\DemoData;
    $sub = DemoData::subscription();
    $history = array_filter(DemoData::subscriptions(), fn ($s) => $s['customer'] === 'Priya Sharma');
@endphp
@extends('layouts.dashboard', ['title' => 'My Subscription'])

@section('content')
    <x-page-head title="My Subscription" text="Manage your plan, validity and renewals.">
        <a href="{{ route('checkout') }}" class="btn btn-brand"><i class="fa-solid fa-rotate"></i> Renew now</a>
    </x-page-head>

    <div class="row g-4 mb-4">
        <div class="col-lg-7" data-reveal>
            <div class="price-card featured h-100" data-tilt="3">
                <span class="shine"></span>
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-3d tone-blue"><i class="fa-solid fa-crown"></i></div>
                        <div><small class="text-muted-x">Current plan</small><h3 class="h4 mb-0">{{ $sub['plan'] }}</h3></div>
                    </div>
                    <x-badge status="Active" />
                </div>
                <div class="row g-3 mt-3">
                    @foreach ([['Amount paid', '₹'.$sub['amount'], 'fa-indian-rupee-sign', 'green'], ['Validity', $sub['days_total'].' days', 'fa-calendar-days', 'violet'], ['Start date', $sub['start'], 'fa-play', 'blue'], ['Expiry date', $sub['expiry'], 'fa-flag-checkered', 'rose']] as [$l, $v, $i, $t])
                        <div class="col-6"><div class="d-flex gap-3 align-items-center p-3 rounded-4 tone-{{ $t }}" style="background:var(--tbg)"><span class="icon-soft" style="background:#fff"><i class="fa-solid {{ $i }}"></i></span><div><small class="text-muted-x d-block">{{ $l }}</small><strong class="text-dark">{{ $v }}</strong></div></div></div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between small mb-2"><span class="fw-semibold text-dark">Validity used</span><span class="text-muted-x">{{ $sub['days_total'] - $sub['days_left'] }} / {{ $sub['days_total'] }} days</span></div>
                    <div class="progress-x"><span style="width:{{ round(($sub['days_total'] - $sub['days_left']) / $sub['days_total'] * 100) }}%"></span></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5" data-reveal data-delay="100">
            <div class="panel h-100">
                <div class="panel-head"><div><h5>Renewal</h5><p>Extend your access before it expires</p></div></div>
                <div class="panel-body">
                    @include('partials.ring', ['progress' => round($sub['days_left'] / $sub['days_total'] * 100), 'value' => $sub['days_left'], 'label' => 'days left', 'size' => 150])
                    <div class="alert-x info mt-4"><i class="fa-solid fa-circle-info"></i><div>Renewing now adds <strong>30 days</strong> after your current expiry ({{ $sub['expiry'] }}). Subscriptions never auto-debit.</div></div>
                    <a href="{{ route('checkout') }}" class="btn btn-brand w-100 mt-3">Renew for ₹{{ config('site.plan.price') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head"><div><h5>Subscription history</h5><p>All your past and current plans</p></div></div>
        <div class="table-responsive">
            <table class="table table-x">
                <thead><tr><th>ID</th><th>Plan</th><th>Amount</th><th>Start</th><th>Expiry</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($history as $s)
                        <tr><td><span class="mono">{{ $s['id'] }}</span></td><td class="fw-semibold text-dark">{{ $s['plan'] }}</td><td>₹{{ $s['amount'] }}</td><td>{{ $s['start'] }}</td><td>{{ $s['expiry'] }}</td><td><x-badge :status="$s['status']" /></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
