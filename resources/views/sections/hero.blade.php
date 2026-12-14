<section class="hero">
    <span class="blob blob-1"></span><span class="blob blob-2"></span><span class="blob blob-3"></span>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-reveal="left">
                <span class="eyebrow"><span class="dot"></span> Therapist-guided wellness, at home</span>
                <h1>Feel calmer, focus better &amp; <span class="text-gradient">heal at your own pace.</span></h1>
                <p class="lead">Psychotherapist brings clinically guided exercise videos, a personal wellness dashboard and direct doctor support together — all for one simple 30-day plan.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('checkout') }}" class="btn btn-brand btn-lg">Subscribe Now — ₹{{ config('site.plan.price') }} <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#demo-player" class="btn btn-white btn-lg" ><span class="d-inline-grid rounded-circle text-white" style="width:30px;height:30px;place-items:center;background:var(--grad);font-size:.7rem"><i class="fa-solid fa-play ms-1"></i></span> Watch Demo</a>
                </div>
                <div class="hero-trust">
                    <div class="avatar-stack">
                        <span class="tone-blue">PS</span><span class="tone-violet">AM</span><span class="tone-teal">KN</span><span class="tone-amber">SI</span>
                    </div>
                    <div>
                        <div class="stars">★★★★★</div>
                        <small class="text-muted-x">Loved by <strong class="text-dark">2,400+</strong> members across India</small>
                    </div>
                </div>
                <div class="hero-stats">
                    <div><strong data-count="2400" data-suffix="+">0</strong><span>Active members</span></div>
                    <div><strong data-count="98" data-suffix="%">0</strong><span>Support resolved</span></div>
                    <div><strong>24h</strong><span>Doctor reply time</span></div>
                </div>
            </div>
            <div class="col-lg-6" data-reveal="zoom" data-delay="150">
                <div class="scene3d">
                    <div class="scene-inner">
                        @include('partials.orb')
                        <div class="orb-shadow"></div>

                        <div class="float-card fc-1 tone-blue d-flex align-items-center gap-3">
                            <span class="fc-icon"><i class="fa-solid fa-eye"></i></span>
                            <div><h6>Eye Exercises</h6><p>Today's session · 12 sec</p></div>
                        </div>
                        <div class="float-card fc-2">
                            <div class="d-flex justify-content-between align-items-center gap-3">
                                <h6>Weekly progress</h6><span class="badge-x success plain">+18%</span>
                            </div>
                            <div class="mini-bars"><i style="height:40%"></i><i style="height:65%"></i><i style="height:50%"></i><i style="height:80%"></i><i style="height:70%"></i><i style="height:95%"></i><i style="height:85%"></i></div>
                        </div>
                        <div class="float-card fc-3 tone-teal d-flex align-items-center gap-3">
                            <span class="fc-icon"><i class="fa-solid fa-user-doctor"></i></span>
                            <div><h6>Doctor support</h6><p><span class="pulse-dot me-1"></span> Online now</p></div>
                        </div>
                        <div class="float-card fc-4 tone-violet text-center">
                            <span class="fc-icon mx-auto mb-2"><i class="fa-solid fa-crown"></i></span>
                            <h6>17 days</h6><p>left in plan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
