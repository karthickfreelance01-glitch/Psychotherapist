<section class="section video-section" id="demo">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow eyebrow-dark"><span class="dot"></span> Free demo video</span>
            <h2>Eye Exercises Demo</h2>
            <p>Try a real session before you subscribe. This short guided routine relaxes eye muscles and eases screen strain — the same quality you get in every subscription video.</p>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="video-stage">
                    <div class="video-chip vc-a"><i class="fa-solid fa-stopwatch"></i><div>12-second routine<small>Repeat 3× a day</small></div></div>
                    <div class="video-chip vc-b"><i class="fa-solid fa-mobile-screen"></i><div>Watch anywhere<small>Mobile &amp; desktop</small></div></div>
                    <div class="video-frame">
                        @include('partials.player', ['static' => true])
                    </div>
                    <div class="video-glow"></div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1" data-reveal="right">
                <h3 class="h4 mb-3">What you'll practise</h3>
                <ul class="list-unstyled video-points m-0">
                    <li><span class="vp-icon"><i class="fa-solid fa-arrows-left-right"></i></span><div><h6>Focus shifting</h6><p>Train your eyes to move smoothly between near and far points.</p></div></li>
                    <li><span class="vp-icon"><i class="fa-solid fa-rotate"></i></span><div><h6>Slow eye rotations</h6><p>Gentle circular movements to release tension in eye muscles.</p></div></li>
                    <li><span class="vp-icon"><i class="fa-solid fa-hands"></i></span><div><h6>Palming &amp; relaxation</h6><p>Warm, dark rest that soothes tired, dry eyes after screen time.</p></div></li>
                </ul>
                <a href="{{ route('checkout') }}" class="btn btn-brand btn-lg w-100 mt-4">Unlock all sessions <i class="fa-solid fa-unlock"></i></a>
            </div>
        </div>
    </div>
</section>
