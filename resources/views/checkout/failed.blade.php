@extends('layouts.public', ['seo' => ['title' => 'Payment Failed | Psychotherapist', 'robots' => 'noindex, nofollow']])

@section('content')
<section class="checkout-shell">
    <div class="container" style="max-width:640px">
        <div class="panel p-4 p-md-5 text-center" data-reveal="zoom">
            <div class="result-icon tone-rose"><i class="fa-solid fa-xmark"></i></div>
            <h1 class="mt-4 mb-2" style="font-size:2rem;font-weight:800">Payment not completed</h1>
            <p class="text-muted-x">Your payment was cancelled or declined, so your subscription has <strong>not</strong> been activated. If money was debited, it will be refunded automatically within 5–7 working days.</p>
            <div class="alert-x warn text-start mt-4"><i class="fa-solid fa-lightbulb"></i><div><strong>Common reasons:</strong> insufficient balance, wrong OTP / UPI PIN, bank server timeout, or the payment window was closed.</div></div>
            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                <a href="{{ route('checkout') }}" class="btn btn-brand btn-lg"><i class="fa-solid fa-rotate-right"></i> Try again</a>
                <a href="{{ route('contact') }}" class="btn btn-white btn-lg"><i class="fa-solid fa-headset"></i> Contact support</a>
            </div>
        </div>
    </div>
</section>
@endsection
