@php
    $docs = [
        'privacy-policy' => [
            'title' => 'Privacy Policy', 'icon' => 'fa-user-shield',
            'sections' => [
                ['Information we collect', 'We collect your name, email address, mobile number and optional profile photo when you register, along with the details you share in support requests. Payment card details are handled entirely by Razorpay; we only store the Razorpay order ID, payment ID, amount and status.'],
                ['How we use your information', 'To create and manage your account, activate your subscription, respond to doctor support requests, send receipts and important service updates, and improve the platform.'],
                ['Data security', 'Passwords are hashed, all traffic is encrypted over HTTPS and access to customer data is restricted to authorised staff and clinicians.'],
                ['Sharing', 'We never sell your data. We share only what is necessary with service providers such as Razorpay (payments) and our email provider, under strict confidentiality.'],
                ['Your rights', 'You can view and update your profile at any time from your dashboard, and request deletion of your account by contacting '.config('site.email').'.'],
            ],
        ],
        'terms-and-conditions' => [
            'title' => 'Terms & Conditions', 'icon' => 'fa-file-contract',
            'sections' => [
                ['Acceptance', 'By creating an account or purchasing a subscription you agree to these terms.'],
                ['Nature of service', 'Psychotherapist provides educational, guided wellness exercises and written doctor support. It is not a substitute for emergency services, diagnosis or in-person treatment.'],
                ['Subscription', 'The '.config('site.plan.name').' plan costs ₹'.config('site.plan.price').' and is valid for '.config('site.plan.validity').' days from successful payment verification. Subscriptions do not auto-renew.'],
                ['Account responsibility', 'You are responsible for keeping your login credentials secure. Accounts are personal and may not be shared.'],
                ['Content', 'All videos and materials are the property of Psychotherapist and may not be downloaded, copied or redistributed.'],
            ],
        ],
        'refund-policy' => [
            'title' => 'Refund Policy', 'icon' => 'fa-rotate-left',
            'sections' => [
                ['Eligibility', 'You may request a full refund within 48 hours of purchase if you have not watched any premium session or raised a doctor support request.'],
                ['Failed or duplicate payments', 'If money was debited but your subscription was not activated, or you were charged twice, the amount is refunded automatically to the original payment method within 5–7 working days.'],
                ['How to request', 'Email '.config('site.email').' with your registered email address and Razorpay payment ID (available in Payment History).'],
                ['Processing time', 'Approved refunds are processed via Razorpay and typically reflect in 5–7 working days depending on your bank.'],
            ],
        ],
    ];
    $doc = $docs[$page];
@endphp
@extends('layouts.public', ['seo' => [
    'title' => $doc['title'].' | Psychotherapist',
    'description' => $doc['title'].' for the Psychotherapist subscription platform.',
    'robots' => $page === 'refund-policy' ? 'noindex, follow' : 'index, follow',
]])

@section('content')
    @include('partials.page-hero', ['eyebrow' => 'Legal', 'title' => e($doc['title']), 'text' => 'Last updated: 01 December 2026', 'crumb' => $doc['title']])
    <section class="section bg-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    <nav class="legal-nav">
                        @foreach ($docs as $slug => $d)
                            <a href="{{ route('legal', $slug) }}" class="{{ $slug === $page ? 'active' : '' }}"><i class="fa-solid {{ $d['icon'] }}"></i> {{ $d['title'] }}</a>
                        @endforeach
                    </nav>
                </div>
                <div class="col-lg-9">
                    <article class="legal" data-reveal>
                        @foreach ($doc['sections'] as $i => [$h, $p])
                            <h2>{{ $i + 1 }}. {{ $h }}</h2>
                            <p>{{ $p }}</p>
                        @endforeach
                        <div class="alert-x info mt-4"><i class="fa-solid fa-circle-info"></i><div>Questions about this policy? Write to <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.</div></div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
