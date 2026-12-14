@php $plan = config('site.plan'); @endphp
<section class="section bg-soft" id="pricing">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow"><span class="dot"></span> Subscription plan</span>
            <h2>One simple plan. <span class="text-gradient">Everything included.</span></h2>
            <p>No hidden fees, no auto-renewal. Pay once and enjoy full access for {{ $plan['validity'] }} days.</p>
        </div>
        <div class="row g-4 justify-content-center align-items-stretch pricing-wrap">
            <div class="col-md-8 col-lg-5" data-reveal="zoom">
                <div class="price-card featured" data-tilt="5">
                    <span class="shine"></span>
                    <span class="ribbon">Most popular</span>
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-3d tone-blue" style="width:52px;height:52px;font-size:1.2rem"><i class="fa-solid fa-crown"></i></div>
                        <div>
                            <div class="plan-name">{{ $plan['name'] }}</div>
                            <small class="text-muted-x">Full access subscription</small>
                        </div>
                    </div>
                    <div class="price"><span class="cur">₹</span><span class="amt">{{ $plan['price'] }}</span><span class="per">/ {{ $plan['validity'] }} days</span></div>
                    <span class="validity"><i class="fa-regular fa-calendar-check"></i> Valid for {{ $plan['validity'] }} days from activation</span>
                    <ul class="check-list my-4">
                        @foreach ($plan['features'] as $feature)
                            <li><i class="fa-solid fa-check"></i> {{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('checkout') }}" class="btn btn-brand btn-lg w-100">Subscribe Now <i class="fa-solid fa-arrow-right"></i></a>
                    <div class="secure-row">
                        <span><i class="fa-solid fa-lock"></i> Secure Razorpay checkout</span>
                        <span><i class="fa-solid fa-bolt"></i> Instant activation</span>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-lg-4" data-reveal="right" data-delay="120">
                <div class="price-side">
                    <h3 class="h5 mb-3">Why members choose us</h3>
                    <div class="ps-item"><i class="fa-solid fa-circle-play"></i><div><h6>Guided video library</h6><p>Eye care, breathing, sleep, anxiety relief and more.</p></div></div>
                    <div class="ps-item"><i class="fa-solid fa-user-doctor"></i><div><h6>Doctor support</h6><p>Submit requests and track responses in your dashboard.</p></div></div>
                    <div class="ps-item"><i class="fa-solid fa-receipt"></i><div><h6>Instant receipts</h6><p>Download an invoice for every payment.</p></div></div>
                    <div class="ps-item"><i class="fa-solid fa-rotate"></i><div><h6>Renew anytime</h6><p>One-click renewal when your 30 days end.</p></div></div>
                    <div class="ps-quote">
                        <div class="ps-stars" aria-label="Rated 4.9 out of 5"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                        <p>“The short guided routines fit into my lunch break. My sleep has improved in just two weeks.”</p>
                        <span>— Priya S., member since 2026</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
