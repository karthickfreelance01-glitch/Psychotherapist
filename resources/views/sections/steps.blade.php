<section class="section bg-soft" id="how-it-works">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow"><span class="dot"></span> How it works</span>
            <h2>Start your journey in <span class="text-gradient">4 simple steps</span></h2>
            <p>From sign-up to your first guided session in less than five minutes.</p>
        </div>
        <div class="row g-5 steps">
            @foreach (config('site.steps') as $i => $s)
                <div class="col-sm-6 col-lg-3" data-reveal data-delay="{{ $i * 120 }}">
                    <div class="step-card">
                        <div class="step-cube">
                            <span class="step-num">{{ $i + 1 }}</span>
                            <div class="step-cube-inner"><i class="fa-solid {{ $s['icon'] }}"></i></div>
                        </div>
                        <h4>{{ $s['title'] }}</h4>
                        <p>{{ $s['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
