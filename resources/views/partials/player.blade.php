@php
    $v = $video ?? \App\Support\DemoData::videos()[0];
    $static = $static ?? false;
    $poster = asset($v['poster']);
@endphp
<div class="player {{ $static ? 'player-static' : '' }}" id="{{ $id ?? 'demo-player' }}">
    <span class="player-badge"><i class="fa-solid {{ $v['icon'] }}"></i> {{ $v['title'] }}</span>
    @if ($static)
        <video preload="none" muted playsinline tabindex="-1" poster="{{ $poster }}" aria-label="{{ $v['title'] }} preview">
            <source src="{{ asset($v['src']) }}" type="video/mp4">
        </video>
        <span class="player-static-foot"><i class="fa-regular fa-clock"></i> {{ $v['duration'] }} guided routine</span>
    @else
        <video preload="none" playsinline poster="{{ $poster }}" aria-label="{{ $v['title'] }} video">
            <source src="{{ asset($v['src']) }}" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>
        <button class="player-overlay" type="button" aria-label="Play {{ $v['title'] }} video">
            <span class="play-btn"><i class="fa-solid fa-play"></i></span>
            <span class="po-label">{{ $v['access'] === 'Free' ? 'Play the free demo' : 'Play session' }}</span>
        </button>
    @endif
</div>
