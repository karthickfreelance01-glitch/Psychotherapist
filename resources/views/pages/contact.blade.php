@extends('layouts.public', ['seo' => [
    'title' => 'Contact Psychotherapist | Support & Enquiries',
    'description' => 'Get in touch with the Psychotherapist team for subscription, payment or general enquiries.',
]])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Contact us',
        'title' => 'We’re here to <span class="text-gradient">help you</span>',
        'text' => 'Questions about the platform, your subscription or payments? Send us a message.',
        'crumb' => 'Contact Us',
    ])
    <section class="section bg-white">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5" data-reveal="left">
                    <div class="d-grid gap-3">
                        <div class="contact-card tone-blue"><span class="icon-soft"><i class="fa-solid fa-phone"></i></span><div><h6>Call us</h6><p><a href="tel:{{ str_replace(' ', '', config('site.phone')) }}">{{ config('site.phone') }}</a></p><p>{{ config('site.hours') }}</p></div></div>
                        <div class="contact-card tone-violet"><span class="icon-soft"><i class="fa-solid fa-envelope"></i></span><div><h6>Email</h6><p><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></p><p>We reply within 24 hours</p></div></div>
                        <div class="contact-card tone-teal"><span class="icon-soft"><i class="fa-solid fa-location-dot"></i></span><div><h6>Visit</h6><p>{{ config('site.address') }}</p></div></div>
                        <div class="alert-x warn"><i class="fa-solid fa-triangle-exclamation"></i><div><strong>In crisis?</strong> This platform is not for emergencies. Call 112 or Tele-MANAS on 14416 (24×7, free).</div></div>
                    </div>
                </div>
                <div class="col-lg-7" data-reveal="right">
                    <form class="form-panel" data-demo="Thanks! Your message has been sent. We'll get back to you soon." novalidate>
                        <h3 class="h4 mb-1">Send us a message</h3>
                        <p class="text-muted-x mb-4">Fill in the form and our team will contact you.</p>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="c-name">Full name</label><div class="input-icon"><i class="fa-regular fa-user"></i><input id="c-name" class="form-control" placeholder="Your name" required></div></div>
                            <div class="col-md-6"><label class="form-label" for="c-email">Email</label><div class="input-icon"><i class="fa-regular fa-envelope"></i><input id="c-email" type="email" class="form-control" placeholder="you@example.com" required></div></div>
                            <div class="col-md-6"><label class="form-label" for="c-phone">Mobile number</label><div class="input-icon"><i class="fa-solid fa-mobile-screen"></i><input id="c-phone" type="tel" class="form-control" placeholder="+91 98765 43210"></div></div>
                            <div class="col-md-6"><label class="form-label" for="c-subject">Subject</label><select id="c-subject" class="form-select"><option>General enquiry</option><option>Subscription</option><option>Payment issue</option><option>Technical support</option></select></div>
                            <div class="col-12"><label class="form-label" for="c-msg">Message</label><textarea id="c-msg" class="form-control" rows="5" placeholder="How can we help you?" required></textarea></div>
                            <div class="col-12"><button type="submit" class="btn btn-brand btn-lg w-100">Send message <i class="fa-solid fa-paper-plane"></i></button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
