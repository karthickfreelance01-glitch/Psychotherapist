<section class="section bg-white" id="features">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow"><span class="dot"></span> Features &amp; services</span>
            <h2>Everything you need for a <span class="text-gradient">healthier mind</span></h2>
            <p>Thoughtfully designed tools that make it easy to stay consistent with your wellness routine.</p>
        </div>
        <div class="row g-4">
            @foreach (config('site.features') as $i => $f)
                <div class="col-md-6 col-lg-4" data-reveal data-delay="{{ $i * 80 }}">
                    <article class="feature-card tone-{{ $f['tone'] }}" data-tilt="7">
                        <div class="icon-3d"><i class="fa-solid {{ $f['icon'] }}"></i></div>
                        <h3>{{ $f['title'] }}</h3>
                        <p>{{ $f['text'] }}</p>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
