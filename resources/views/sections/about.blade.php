<section class="section bg-white" id="about">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-reveal="left">
                <div class="about-visual">
                    <div class="about-panel">
                        <div class="doc-avatar"><i class="fa-solid fa-user-doctor"></i></div>
                        <h3>{{ config('site.doctor') }}</h3>
                        <p class="mb-0" style="opacity:.85">Lead Psychotherapist · 12+ years helping people manage stress, anxiety, sleep and focus.</p>
                        <div class="stat-row">
                            <div><strong>12+</strong><span>Years</span></div>
                            <div><strong>5k+</strong><span>Sessions</span></div>
                            <div><strong>4.9</strong><span>Rating</span></div>
                        </div>
                    </div>
                    <div class="about-chip tone-green">
                        <span class="icon-soft"><i class="fa-solid fa-shield-heart"></i></span>
                        <div><strong class="d-block font-head text-dark" style="font-size:.92rem">Private &amp; secure</strong><small class="text-muted-x">Your data stays yours</small></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-reveal="right">
                <span class="eyebrow"><span class="dot"></span> About Psychotherapist</span>
                <h2 class="mt-3 mb-3" style="font-size:clamp(1.8rem,3vw,2.5rem);font-weight:800">Professional care, made <span class="text-gradient">simple and affordable</span></h2>
                <p class="text-muted-x" style="font-size:1.05rem">Psychotherapist is an online wellness platform led by qualified clinicians. We turn proven therapy techniques into short, easy-to-follow video exercises and pair them with real doctor support — so help is never more than a click away.</p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6"><div class="benefit tone-blue"><span class="icon-soft"><i class="fa-solid fa-clock"></i></span><div><h6>Learn anytime</h6><p>Watch sessions whenever it suits your day.</p></div></div></div>
                    <div class="col-sm-6"><div class="benefit tone-violet"><span class="icon-soft"><i class="fa-solid fa-user-doctor"></i></span><div><h6>Real clinicians</h6><p>Written answers from our doctor team.</p></div></div></div>
                    <div class="col-sm-6"><div class="benefit tone-teal"><span class="icon-soft"><i class="fa-solid fa-indian-rupee-sign"></i></span><div><h6>One fair price</h6><p>₹{{ config('site.plan.price') }} for {{ config('site.plan.validity') }} days. No auto-debit.</p></div></div></div>
                    <div class="col-sm-6"><div class="benefit tone-rose"><span class="icon-soft"><i class="fa-solid fa-chart-line"></i></span><div><h6>See your growth</h6><p>Track sessions and validity in your dashboard.</p></div></div></div>
                </div>
                @unless (!empty($hideAboutCta))
                    <a href="{{ route('about') }}" class="btn btn-soft mt-4">Learn more about us <i class="fa-solid fa-arrow-right"></i></a>
                @endunless
            </div>
        </div>
    </div>
</section>
