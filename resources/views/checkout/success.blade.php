@php $p = \App\Support\DemoData::payments()[0]; @endphp
@extends('layouts.public', ['seo' => ['title' => 'Payment Successful | Psychotherapist', 'robots' => 'noindex, nofollow']])

@section('content')
<section class="checkout-shell">
    <div class="container" style="max-width:640px">
        <div class="panel p-4 p-md-5 text-center" data-reveal="zoom">
            <div class="result-icon tone-green"><i class="fa-solid fa-check"></i></div>
            <h1 class="mt-4 mb-2" style="font-size:2rem;font-weight:800">Payment successful!</h1>
            <p class="text-muted-x">Your payment was verified and your <strong>30-day subscription is now active</strong>. A receipt has been sent to your email.</p>
            <ul class="info-list text-start mt-4 p-3 rounded-4" style="background:#f8faff">
                <li><span>Plan</span><strong>{{ config('site.plan.name') }}</strong></li>
                <li><span>Amount paid</span><strong>₹{{ number_format($p['amount'], 2) }}</strong></li>
                <li><span>Razorpay Order ID</span><strong class="mono">{{ $p['order'] }}</strong></li>
                <li><span>Razorpay Payment ID</span><strong class="mono">{{ $p['payment'] }}</strong></li>
                <li><span>Valid</span><strong>01 Dec 2026 → 31 Dec 2026</strong></li>
            </ul>
            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-brand btn-lg">Go to dashboard <i class="fa-solid fa-arrow-right"></i></a>
                <a href="{{ route('customer.payments.invoice', $p['id']) }}" class="btn btn-white btn-lg"><i class="fa-solid fa-download"></i> Receipt</a>
            </div>
        </div>
    </div>
</section>
@endsection
