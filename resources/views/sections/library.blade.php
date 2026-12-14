<section class="section {{ $bg ?? 'bg-white' }}" id="library">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow"><span class="dot"></span> More with a subscription</span>
            <h2>Our <span class="text-gradient">session library</span></h2>
            <p>Every session has its own guided video. Watch the free demo above — subscribers get every premium session for {{ config('site.plan.validity') }} days.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach (array_values(array_filter(\App\Support\DemoData::videos(), fn ($v) => $v['status'] === 'Published')) as $i => $v)
                <div class="col-sm-6 col-lg-4" data-reveal data-delay="{{ ($i % 3) * 90 }}">
                    @include('partials.video-card', ['video' => $v, 'locked' => true, 'static' => true, 'href' => $v['access'] === 'Free' ? '#demo' : route('checkout')])
                </div>
            @endforeach
        </div>
    </div>
</section>
