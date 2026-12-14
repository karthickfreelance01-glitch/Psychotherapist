@extends('layouts.public', ['seo' => [
    'title' => '₹499 / 30 Days Plan | Psychotherapist Subscription',
    'description' => 'Subscribe to Psychotherapist for ₹499 and get 30 days of guided videos, doctor support and progress tracking.',
]])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Subscription plans',
        'title' => 'Simple pricing, <span class="text-gradient">complete care</span>',
        'text' => 'One affordable plan with everything included. Secure payment via Razorpay.',
        'crumb' => 'Subscription Plans',
    ])
    @include('sections.pricing')

    <section class="section bg-white">
        <div class="container" style="max-width:920px">
            <div class="section-head" data-reveal>
                <span class="eyebrow"><span class="dot"></span> Subscription details</span>
                <h2>Free vs <span class="text-gradient">Subscribed</span></h2>
            </div>
            <div class="panel overflow-hidden" data-reveal>
                <div class="table-responsive">
                    <table class="table table-x align-middle">
                        <thead><tr><th>What you get</th><th class="text-center">Free</th><th class="text-center">₹{{ config('site.plan.price') }}<span class="d-none d-sm-inline"> / {{ config('site.plan.validity') }} days</span></th></tr></thead>
                        <tbody>
                            @foreach ([
                                ['Public pages & Eye Exercises Demo', true, true],
                                ['Premium guided exercise videos', false, true],
                                ['Doctor support requests', false, true],
                                ['Progress tracking', false, true],
                                ['Payment history & receipts', true, true],
                                ['Profile & account management', true, true],
                            ] as [$label, $free, $paid])
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $label }}</td>
                                    <td class="text-center">{!! $free ? '<i class="fa-solid fa-circle-check text-success"></i>' : '<i class="fa-solid fa-circle-xmark" style="color:#cbd5e1"></i>' !!}</td>
                                    <td class="text-center"><i class="fa-solid fa-circle-check text-success"></i></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    @include('sections.faq')
@endsection
