@php
    use App\Support\DemoData;
    $subs = array_filter(DemoData::subscriptions(), fn ($s) => $s['customer'] === $customer['name']);
    $pays = array_filter(DemoData::payments(), fn ($p) => $p['customer'] === $customer['name']);
    $tickets = array_filter(DemoData::tickets(), fn ($t) => $t['customer'] === $customer['name']);
@endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => $customer['name']])

@section('content')
    <x-page-head :title="$customer['name']" :back-url="route('admin.customers')" back-label="Customers" crumb="Details">
        <a href="{{ route('admin.customers.edit', $customer['id']) }}" class="btn btn-brand"><i class="fa-solid fa-pen"></i> Edit customer</a>
    </x-page-head>
    <div class="row g-4">
        <div class="col-xl-4" data-reveal>
            <div class="panel p-4 text-center">
                <span class="avatar avatar-lg tone-{{ $customer['tone'] }} mx-auto">{{ $customer['initials'] }}</span>
                <h4 class="mt-3 mb-1">{{ $customer['name'] }}</h4>
                <p class="text-muted-x small">Customer #{{ str_pad($customer['id'], 4, '0', STR_PAD_LEFT) }}</p>
                <div class="d-flex justify-content-center gap-2"><x-badge :status="$customer['status']" /><x-badge :status="$customer['plan']" /></div>
                <ul class="info-list text-start mt-4">
                    <li><span>Email</span><strong>{{ $customer['email'] }}</strong></li>
                    <li><span>Mobile</span><strong>{{ $customer['mobile'] }}</strong></li>
                    <li><span>Joined</span><strong>{{ $customer['joined'] }}</strong></li>
                    <li><span>Expiry</span><strong>{{ $customer['expiry'] }}</strong></li>
                    <li><span>Total spent</span><strong>₹{{ number_format($customer['spent']) }}</strong></li>
                </ul>
                <div class="d-grid gap-2 mt-3">
                    <button class="btn btn-soft" data-toast="Subscription extended by 30 days"><i class="fa-solid fa-calendar-plus"></i> Extend subscription</button>
                    <button class="btn btn-danger-soft" data-toast="Customer account deactivated"><i class="fa-solid fa-user-slash"></i> Deactivate account</button>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5>Subscription history</h5></div>
                <div class="table-responsive"><table class="table table-x">
                    <thead><tr><th>ID</th><th>Start</th><th>Expiry</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($subs as $s)
                            <tr><td><span class="mono">{{ $s['id'] }}</span></td><td>{{ $s['start'] }}</td><td>{{ $s['expiry'] }}</td><td>₹{{ $s['amount'] }}</td><td><x-badge :status="$s['status']" /></td></tr>
                        @empty
                            <tr><td colspan="5"><div class="empty py-4"><div class="e-icon"><i class="fa-solid fa-crown"></i></div>No subscriptions yet</div></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5>Payment history</h5></div>
                <div class="table-responsive"><table class="table table-x">
                    <thead><tr><th>Payment</th><th>Razorpay ID</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($pays as $p)
                            <tr><td><a href="{{ route('admin.payments.show', $p['id']) }}" class="mono">{{ $p['id'] }}</a></td><td><span class="mono">{{ $p['payment'] }}</span></td><td>₹{{ $p['amount'] }}</td><td>{{ $p['date'] }}</td><td><x-badge :status="$p['status']" /></td></tr>
                        @empty
                            <tr><td colspan="5"><div class="empty py-4"><div class="e-icon"><i class="fa-solid fa-receipt"></i></div>No payments yet</div></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
            <div class="panel" data-reveal>
                <div class="panel-head"><h5>Support requests</h5></div>
                <div class="panel-body pt-2">
                    @forelse ($tickets as $t)
                        <a href="{{ route('admin.support.show', $t['id']) }}" class="d-flex gap-3 align-items-center py-3 border-bottom text-reset"><span class="icon-soft tone-teal"><i class="fa-solid fa-comment-medical"></i></span><div class="flex-grow-1"><strong class="d-block text-dark" style="font-size:.9rem">{{ $t['subject'] }}</strong><small class="text-muted-x">{{ $t['id'] }} · {{ $t['date'] }}</small></div><x-badge :status="$t['status']" /></a>
                    @empty
                        <div class="empty py-4"><div class="e-icon"><i class="fa-solid fa-headset"></i></div>No support requests</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
