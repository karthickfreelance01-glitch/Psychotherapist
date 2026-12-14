@php
    use App\Support\DemoData;
    $p = collect(DemoData::payments())->firstWhere('id', $id) ?? DemoData::payments()[0];
    $user = DemoData::user();
@endphp
@extends('layouts.dashboard', ['title' => 'Invoice '.$p['id']])

@section('content')
    <div class="d-flex justify-content-between mb-4 no-print flex-wrap gap-2">
        <a href="{{ route('customer.payments') }}" class="btn btn-outline-x"><i class="fa-solid fa-arrow-left"></i> Back</a>
        <button class="btn btn-brand" onclick="window.print()"><i class="fa-solid fa-download"></i> Download / Print</button>
    </div>
    <div class="invoice" data-reveal>
        <div class="d-flex justify-content-between flex-wrap gap-4 mb-5">
            <div>@include('partials.brand')<p class="small text-muted-x mt-3 mb-0" style="max-width:280px">{{ config('site.address') }}<br>{{ config('site.email') }}</p></div>
            <div class="text-md-end"><h2 class="h3 mb-1">Receipt</h2><span class="mono">INV-{{ substr($p['id'], 4) }}</span><div class="mt-2"><x-badge :status="$p['status']" /></div></div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-sm-6"><small class="text-muted-x text-uppercase fw-semibold">Billed to</small><p class="mb-0 mt-1"><strong class="text-dark">{{ $user['name'] }}</strong><br>{{ $user['email'] }}<br>{{ $user['mobile'] }}</p></div>
            <div class="col-sm-6 text-sm-end"><small class="text-muted-x text-uppercase fw-semibold">Payment details</small><p class="mb-0 mt-1">Date: {{ $p['date'] }}<br>Method: {{ $p['method'] }}<br>Payment ID: <span class="mono">{{ $p['payment'] }}</span></p></div>
        </div>
        <table class="table table-x border rounded-3 overflow-hidden">
            <thead><tr><th>Description</th><th>Validity</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                <tr><td><strong class="text-dark">{{ config('site.plan.name') }}</strong><small class="d-block text-muted-x">Order: {{ $p['order'] }}</small></td><td>30 days</td><td class="text-end">₹{{ number_format($p['amount'], 2) }}</td></tr>
                <tr><td colspan="2" class="text-end fw-semibold">Total paid</td><td class="text-end fw-bold fs-5 text-dark">₹{{ number_format($p['amount'], 2) }}</td></tr>
            </tbody>
        </table>
        <p class="small text-muted-x text-center mt-4 mb-0">This is a computer-generated receipt and does not require a signature. Thank you for choosing {{ config('site.name') }}.</p>
    </div>
@endsection
