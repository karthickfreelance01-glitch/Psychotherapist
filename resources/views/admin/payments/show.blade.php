@php $ok = $payment['status'] === 'Success'; @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => $payment['id']])

@section('content')
    <x-page-head :title="'Payment '.$payment['id']" :back-url="route('admin.payments')" back-label="Payments" crumb="Details">
        <x-badge :status="$payment['status']" />
    </x-page-head>
    <div class="row g-4">
        <div class="col-xl-7" data-reveal>
            <div class="panel mb-4">
                <div class="panel-head"><h5>Razorpay transaction</h5><span class="badge-x warning">Test mode</span></div>
                <div class="panel-body">
                    <ul class="info-list">
                        <li><span>Customer</span><strong>{{ $payment['customer'] }} ({{ $payment['email'] }})</strong></li>
                        <li><span>Amount</span><strong>₹{{ number_format($payment['amount'], 2) }} INR</strong></li>
                        <li><span>Razorpay Order ID</span><strong class="mono">{{ $payment['order'] }}</strong></li>
                        <li><span>Razorpay Payment ID</span><strong class="mono">{{ $payment['payment'] }}</strong></li>
                        <li><span>Method</span><strong>{{ $payment['method'] }}</strong></li>
                        <li><span>Date</span><strong>{{ $payment['date'] }}</strong></li>
                        <li><span>Signature verification</span><strong>{!! $ok ? '<span class="text-success"><i class="fa-solid fa-shield-halved"></i> Verified (HMAC SHA256)</span>' : '<span class="text-muted-x">Not applicable</span>' !!}</strong></li>
                        <li><span>Subscription</span><strong>{!! $ok ? 'Activated · SUB-2031' : '<span class="text-danger">Not activated</span>' !!}</strong></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-5" data-reveal data-delay="100">
            <div class="panel">
                <div class="panel-head"><h5>Webhook events</h5><p class="m-0">Signature checked with webhook secret</p></div>
                <div class="panel-body">
                    <ul class="timeline">
                        <li class="done"><span class="tl-dot"></span><strong>order.created</strong><span>Order created from Laravel backend</span></li>
                        @if ($ok)
                            <li class="done"><span class="tl-dot"></span><strong>payment.authorized</strong><span>Webhook received · signature valid</span></li>
                            <li class="done"><span class="tl-dot"></span><strong>payment.captured</strong><span>Webhook received · processed once (idempotent)</span></li>
                        @elseif ($payment['status'] === 'Failed')
                            <li class="done"><span class="tl-dot" style="border-color:#ef4444;background:#ef4444"></span><strong>payment.failed</strong><span>Bank declined the transaction</span></li>
                        @else
                            <li><span class="tl-dot"></span><strong>Awaiting payment</strong><span>No capture event received</span></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
