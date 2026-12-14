<section class="page-hero">
    <span class="blob blob-1"></span><span class="blob blob-2"></span>
    <div class="container position-relative" data-reveal>
        <span class="eyebrow"><span class="dot"></span> {{ $eyebrow }}</span>
        <h1>{!! $title !!}</h1>
        <p>{{ $text }}</p>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> <span>/</span> <span class="text-dark">{{ $crumb }}</span></nav>
    </div>
</section>
