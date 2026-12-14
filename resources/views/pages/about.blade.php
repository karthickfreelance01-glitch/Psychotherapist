@extends('layouts.public', ['seo' => [
    'title' => 'About Psychotherapist | Our Approach to Mental Wellness',
    'description' => 'Meet the clinicians behind Psychotherapist and learn how we make professional mental wellness support simple and affordable.',
]])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'About us',
        'title' => 'Caring for minds, <span class="text-gradient">one session at a time</span>',
        'text' => 'We believe everyone deserves calm, expert guidance — without long waits or high costs.',
        'crumb' => 'About Us',
    ])
    @include('sections.about', ['hideAboutCta' => true])

    <section class="section bg-soft">
        <div class="container">
            <div class="row g-4">
                @foreach ([
                    ['tone' => 'blue', 'icon' => 'fa-bullseye', 'title' => 'Our mission', 'text' => 'Make evidence-based psychological self-care accessible to every home in India through short, guided video exercises.'],
                    ['tone' => 'violet', 'icon' => 'fa-eye', 'title' => 'Our vision', 'text' => 'A world where looking after your mind is as routine and stigma-free as looking after your body.'],
                    ['tone' => 'teal', 'icon' => 'fa-hand-holding-heart', 'title' => 'Our promise', 'text' => 'Respectful, private care. Clear pricing. Real clinicians reading and answering every support request.'],
                ] as $i => $card)
                    <div class="col-md-4" data-reveal data-delay="{{ $i * 100 }}">
                        <article class="feature-card tone-{{ $card['tone'] }}" data-tilt="6">
                            <div class="icon-3d"><i class="fa-solid {{ $card['icon'] }}"></i></div>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-reveal="left">
                    <span class="eyebrow"><span class="dot"></span> Why subscribe</span>
                    <h2 class="mt-3 mb-3" style="font-size:clamp(1.8rem,3vw,2.4rem);font-weight:800">Small daily habits, <span class="text-gradient">lasting change</span></h2>
                    <p class="text-muted-x">Therapy techniques work best when practised regularly. Your subscription gives you structure, expert content and someone to ask when you're unsure.</p>
                    <ul class="check-list mt-3">
                        <li><i class="fa-solid fa-check"></i> Clinician-designed exercises for stress, sleep, anxiety and focus</li>
                        <li><i class="fa-solid fa-check"></i> Doctor support requests answered within 24 hours</li>
                        <li><i class="fa-solid fa-check"></i> Personal dashboard to track validity, payments and sessions</li>
                        <li><i class="fa-solid fa-check"></i> Transparent ₹{{ config('site.plan.price') }} plan — no auto-debit, renew only if you want</li>
                    </ul>
                </div>
                <div class="col-lg-6" data-reveal="right">
                    <div class="row g-3">
                        @foreach ([['2,400+', 'Active members', 'blue'], ['5,000+', 'Sessions watched', 'violet'], ['98%', 'Requests resolved', 'teal'], ['4.9 / 5', 'Member rating', 'amber']] as [$v, $l, $t])
                            <div class="col-6"><div class="stat-card tone-{{ $t }} text-center py-4"><div class="value">{{ $v }}</div><div class="label">{{ $l }}</div></div></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('sections.cta')
@endsection
