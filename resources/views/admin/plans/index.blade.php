@php $plan = config('site.plan'); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Subscription Plans'])

@section('content')
    <x-page-head title="Subscription plans" text="Create plans and control pricing and validity shown on the website.">
        <a href="{{ route('admin.plans.create') }}" class="btn btn-brand"><i class="fa-solid fa-plus"></i> Create plan</a>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-lg-5" data-reveal>
            <div class="price-card featured" data-tilt="4">
                <span class="shine"></span>
                <div class="d-flex justify-content-between align-items-start"><div class="plan-name">{{ $plan['name'] }}</div><x-badge status="Active" /></div>
                <div class="price"><span class="cur">₹</span><span class="amt">{{ $plan['price'] }}</span><span class="per">/ {{ $plan['validity'] }} days</span></div>
                <ul class="check-list my-3">@foreach ($plan['features'] as $f)<li><i class="fa-solid fa-check"></i> {{ $f }}</li>@endforeach</ul>
                <div class="d-flex gap-2"><a href="{{ route('admin.plans.edit', 1) }}" class="btn btn-brand flex-grow-1"><i class="fa-solid fa-pen"></i> Edit plan</a><a href="{{ route('plans') }}" class="btn btn-white" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i></a></div>
            </div>
        </div>
        <div class="col-lg-7" data-reveal data-delay="100">
            <div class="row g-3">
                <div class="col-6"><x-stat-card label="Active subscribers" value="412" icon="fa-users" tone="blue" /></div>
                <div class="col-6"><x-stat-card label="Plan revenue (all time)" value="₹2.01L" icon="fa-indian-rupee-sign" tone="green" /></div>
                <div class="col-6"><x-stat-card label="Renewal rate" value="68%" icon="fa-rotate" tone="violet" trend="+5% MoM" /></div>
                <div class="col-6"><x-stat-card label="Avg. lifetime" value="2.4 months" icon="fa-clock" tone="amber" /></div>
            </div>
        </div>
    </div>
    <div class="panel" data-reveal>
        <div class="panel-head"><h5>All plans</h5></div>
        <div class="table-responsive"><table class="table table-x">
            <thead><tr><th>Plan</th><th>Price</th><th>Validity</th><th>Subscribers</th><th>Shown on website</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <tr><td class="fw-semibold text-dark">{{ $plan['name'] }}</td><td>₹{{ $plan['price'] }}</td><td>{{ $plan['validity'] }} days</td><td>412</td><td><div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" checked aria-label="Show on website"></div></td><td><x-badge status="Active" /></td><td class="text-end"><div class="table-actions"><a href="{{ route('admin.plans.edit', 1) }}" aria-label="Edit"><i class="fa-solid fa-pen"></i></a></div></td></tr>
                <tr><td class="fw-semibold text-dark">Psychotherapist – 90 Days</td><td>₹1,299</td><td>90 days</td><td>0</td><td><div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" aria-label="Show on website"></div></td><td><x-badge status="Draft" /></td><td class="text-end"><div class="table-actions"><a href="{{ route('admin.plans.edit', 2) }}" aria-label="Edit"><i class="fa-solid fa-pen"></i></a><button class="del" data-toast="Plan deleted" aria-label="Delete"><i class="fa-solid fa-trash"></i></button></div></td></tr>
            </tbody>
        </table></div>
    </div>
@endsection
