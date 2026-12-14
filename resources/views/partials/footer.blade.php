@php $plan = config('site.plan'); @endphp
<footer class="site-footer">
    <div class="container position-relative">
        <div class="row g-5">
            <div class="col-lg-4">
                @include('partials.brand')
                <p class="mt-3 mb-4" style="max-width: 340px;">{{ config('site.tagline') }} Built with care for people who want a calmer, healthier mind.</p>
                <div class="social d-flex gap-2">
                    @foreach (config('site.social') as $s)
                        <a href="{{ $s['url'] }}" aria-label="{{ $s['label'] }}"><i class="fa-brands {{ $s['icon'] }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Company</h6>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('how-it-works') }}">How It Works</a></li>
                    <li><a href="{{ route('demo') }}">Demo Video</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Legal</h6>
                <ul>
                    <li><a href="{{ route('legal', 'privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('legal', 'terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('legal', 'refund-policy') }}">Refund Policy</a></li>
                    <li><a href="{{ route('plans') }}">Subscription Details</a></li>
                </ul>
            </div>
            <div class="col-md-6 col-lg-4">
                <h6>Get in touch</h6>
                <ul>
                    <li class="d-flex gap-2"><i class="fa-solid fa-location-dot mt-1 text-primary"></i><span>{{ config('site.address') }}</span></li>
                    <li class="d-flex gap-2"><i class="fa-solid fa-phone mt-1 text-primary"></i><a href="tel:{{ str_replace(' ', '', config('site.phone')) }}">{{ config('site.phone') }}</a></li>
                    <li class="d-flex gap-2"><i class="fa-solid fa-envelope mt-1 text-primary"></i><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                </ul>
                <div class="footer-plan d-flex align-items-center justify-content-between gap-3 mt-4">
                    <div>
                        <small class="d-block mb-1">{{ $plan['name'] }}</small>
                        <strong>₹{{ $plan['price'] }}</strong> <span>/ {{ $plan['validity'] }} days</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-brand btn-sm">Subscribe</a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</span>
            <span><i class="fa-solid fa-lock me-1"></i> Payments secured by Razorpay &middot; Not for emergencies — call 112 / Tele-MANAS 14416</span>
        </div>
    </div>
</footer>
