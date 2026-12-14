@extends('layouts.public', ['seo' => [
    'title' => 'How Psychotherapist Works | 4 Simple Steps',
    'description' => 'Register, choose the ₹499 plan, pay securely with Razorpay and start your guided sessions instantly.',
]])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'How it works',
        'title' => 'From sign-up to <span class="text-gradient">first session</span> in minutes',
        'text' => 'A clear, secure process designed to get you the support you need without any friction.',
        'crumb' => 'How It Works',
    ])
    @include('sections.steps')

    <section class="section bg-white">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow"><span class="dot"></span> Inside your dashboard</span>
                <h2>What happens <span class="text-gradient">after you subscribe</span></h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['tone' => 'blue', 'icon' => 'fa-circle-check', 'title' => 'Instant activation', 'text' => 'Once Razorpay confirms your payment and our server verifies it, your 30-day plan starts immediately.'],
                    ['tone' => 'violet', 'icon' => 'fa-photo-film', 'title' => 'Unlock all videos', 'text' => 'Premium sessions in your Demo Videos section unlock for the full validity period.'],
                    ['tone' => 'teal', 'icon' => 'fa-headset', 'title' => 'Ask your doctor', 'text' => 'Raise a support request, follow its status and read the doctor’s reply in one place.'],
                    ['tone' => 'amber', 'icon' => 'fa-bell', 'title' => 'Renewal reminder', 'text' => 'Your dashboard shows remaining days. When the plan expires, paid content locks until you renew.'],
                ] as $i => $c)
                    <div class="col-md-6 col-lg-3" data-reveal data-delay="{{ $i * 90 }}">
                        <article class="feature-card tone-{{ $c['tone'] }}" data-tilt="6">
                            <div class="icon-3d"><i class="fa-solid {{ $c['icon'] }}"></i></div>
                            <h3>{{ $c['title'] }}</h3>
                            <p>{{ $c['text'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @include('sections.faq')
    @include('sections.cta')
@endsection
