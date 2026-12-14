@php $plan = config('site.plan'); $user = \App\Support\DemoData::user(); @endphp
@extends('layouts.public', ['seo' => ['title' => 'Checkout | Psychotherapist', 'robots' => 'noindex, nofollow']])

@section('content')
<section class="checkout-shell">
    <div class="container">
        <div class="text-center mb-5" data-reveal>
            <span class="eyebrow"><span class="dot"></span> Secure checkout</span>
            <h1 class="mt-3" style="font-size:clamp(1.8rem,3vw,2.5rem);font-weight:800">Complete your <span class="text-gradient">subscription</span></h1>
            <div class="d-flex justify-content-center gap-2 gap-md-4 mt-4 flex-wrap small fw-semibold">
                <span class="text-success"><i class="fa-solid fa-circle-check"></i> Account</span>
                <span style="color:var(--brand-700)"><i class="fa-solid fa-circle-dot"></i> Payment</span>
                <span class="text-muted-x"><i class="fa-regular fa-circle"></i> Activation</span>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-7" data-reveal="left">
                <div class="panel">
                    <div class="panel-head"><div><h5>Billing details</h5><p>Logged in as {{ $user['email'] }}</p></div><span class="badge-x success">Verified account</span></div>
                    <div class="panel-body">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" value="{{ $user['name'] }}" readonly></div>
                            <div class="col-md-6"><label class="form-label">Mobile</label><input class="form-control" value="{{ $user['mobile'] }}" readonly></div>
                            <div class="col-12"><label class="form-label">Email</label><input class="form-control" value="{{ $user['email'] }}" readonly></div>
                        </div>
                        <h6 class="mt-4 mb-3">Pay securely using</h6>
                        <div class="pay-methods">
                            <div><i class="fa-solid fa-qrcode"></i>UPI</div>
                            <div><i class="fa-regular fa-credit-card"></i>Cards</div>
                            <div><i class="fa-solid fa-building-columns"></i>Net Banking</div>
                            <div><i class="fa-solid fa-wallet"></i>Wallets</div>
                        </div>
                        <div class="alert-x info mt-4"><i class="fa-solid fa-shield-halved"></i><div>Your payment is processed by <strong>Razorpay</strong>. We never see or store your card details, and your plan activates only after the payment is verified on our server.</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-reveal="right">
                <div class="price-card featured p-4" style="height:auto">
                    <span class="shine"></span>
                    <h5 class="mb-3">Order summary</h5>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background:var(--brand-50)">
                        <div class="icon-3d tone-blue" style="width:48px;height:48px;font-size:1.1rem;transform:none"><i class="fa-solid fa-crown"></i></div>
                        <div><strong class="d-block text-dark font-head">{{ $plan['name'] }}</strong><small class="text-muted-x">{{ $plan['validity'] }} days validity</small></div>
                    </div>
                    <ul class="info-list mt-3">
                        <li><span>Plan price</span><strong>₹{{ number_format($plan['price'], 2) }}</strong></li>
                        <li><span>Validity</span><strong>{{ $plan['validity'] }} days</strong></li>
                        <li><span>Starts</span><strong>On payment success</strong></li>
                        <li><span class="fw-bold text-dark">Total payable</span><strong class="fs-5 text-gradient fw-800">₹{{ number_format($plan['price'], 2) }}</strong></li>
                    </ul>
                    <button class="btn btn-brand btn-lg w-100 mt-2" data-bs-toggle="modal" data-bs-target="#rzpModal"><i class="fa-solid fa-lock"></i> Pay ₹{{ $plan['price'] }} with Razorpay</button>
                    <div class="secure-row"><span><i class="fa-solid fa-lock"></i> 256-bit SSL</span><span><i class="fa-solid fa-rotate-left"></i> 48h refund</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="rzpModal" tabindex="-1" aria-labelledby="rzpTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 bg-transparent">
            <div class="rzp-modal">
                <div class="rzp-head">
                    <span class="brand-mark" style="transform:none"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round"><path d="M5 4v4a7 7 0 0 0 14 0V4"/><path d="M12 3v18"/><path d="M8.5 21h7"/></svg></span>
                    <div class="flex-grow-1"><strong id="rzpTitle" class="d-block">{{ config('site.name') }}</strong><small style="opacity:.8">{{ $plan['name'] }}</small></div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3"><span class="text-muted-x small">Amount</span><strong class="fs-4 text-dark">₹{{ number_format($plan['price'], 2) }}</strong></div>
                    <span class="badge-x warning mb-3">Test mode</span>
                    <div class="d-grid gap-2">
                        @foreach ([['fa-qrcode', 'UPI / QR', 'Google Pay, PhonePe, Paytm'], ['fa-regular fa-credit-card', 'Card', 'Visa, Mastercard, RuPay'], ['fa-building-columns', 'Netbanking', 'All Indian banks']] as [$ic, $t, $d])
                            <label class="quick-link py-2" style="cursor:pointer"><span class="icon-soft tone-blue"><i class="fa-solid {{ $ic }}"></i></span><span><strong>{{ $t }}</strong><small>{{ $d }}</small></span><input class="form-check-input ms-auto" type="radio" name="m" {{ $loop->first ? 'checked' : '' }}></label>
                        @endforeach
                    </div>
                    <a href="{{ route('payment.success') }}" class="btn btn-lg w-100 mt-4 text-white" style="background:#3395ff">Pay ₹{{ $plan['price'] }}</a>
                    <a href="{{ route('payment.failed') }}" class="btn btn-sm btn-outline-x w-100 mt-2">Simulate failed payment</a>
                    <p class="text-center small text-muted-x mt-3 mb-0"><i class="fa-solid fa-lock"></i> Secured by Razorpay</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
