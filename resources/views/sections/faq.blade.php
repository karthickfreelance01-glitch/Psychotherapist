<section class="section bg-white" id="faq">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4" data-reveal="left">
                <span class="eyebrow"><span class="dot"></span> FAQ</span>
                <h2 class="mt-3" style="font-size:clamp(1.8rem,3vw,2.4rem);font-weight:800">Questions? <span class="text-gradient">We've got answers.</span></h2>
                <p class="text-muted-x">Can't find what you're looking for? Our team is happy to help.</p>
                <a href="{{ route('contact') }}" class="btn btn-soft mt-2"><i class="fa-regular fa-envelope"></i> Contact support</a>
            </div>
            <div class="col-lg-8" data-reveal="right">
                <div class="accordion faq" id="faqAcc">
                    @foreach (config('site.faqs') as $i => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq{{ $i }}">{{ $faq['q'] }}</button>
                            </h3>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqAcc">
                                <div class="accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
