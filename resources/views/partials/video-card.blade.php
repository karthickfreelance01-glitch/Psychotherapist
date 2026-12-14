@php
    $static = $static ?? false;
    $locked = !empty($locked) && $video['access'] !== 'Free';
@endphp
<a href="{{ $href }}" class="video-card tone-{{ $video['tone'] }} {{ $static ? 'is-static' : '' }}">
    <div class="thumb has-video">
        <video class="thumb-video" muted playsinline loop preload="none" poster="{{ asset($video['poster']) }}" src="{{ asset($video['src']) }}" aria-hidden="true" tabindex="-1"></video>
        <span class="thumb-shade"></span>
        <span class="t-cat"><i class="fa-solid {{ $video['icon'] }}"></i></span>
        <span class="t-access"><span class="badge-x {{ $video['access'] === 'Free' ? 'success' : 'primary' }}" style="background:#fff">{{ $video['access'] }}</span></span>
        @if ($locked)
            <span class="t-lock-chip"><i class="fa-solid fa-lock"></i> Subscribers</span>
        @elseif (!$static)
            <span class="t-play"><i class="fa-solid fa-play"></i></span>
        @endif
        <span class="t-dur"><i class="fa-regular fa-clock me-1"></i>{{ $video['duration'] }}</span>
    </div>
    <div class="vc-body">
        <small class="text-uppercase fw-semibold" style="color:var(--tfg);font-size:.7rem;letter-spacing:.08em">{{ $video['category'] }}</small>
        <h6>{{ $video['title'] }}</h6>
        <p>{{ $video['text'] }}</p>
        <div class="vc-meta">
            <span><i class="fa-regular fa-eye me-1"></i>{{ number_format($video['views']) }} views</span>
            <span class="fw-semibold" style="color:var(--brand-600)">{{ $locked ? 'Subscribe to unlock' : ($static ? 'Free demo' : 'Watch now') }} <i class="fa-solid fa-arrow-right ms-1"></i></span>
        </div>
    </div>
</a>
