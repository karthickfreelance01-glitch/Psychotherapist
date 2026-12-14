@props(['title', 'text' => null, 'crumb' => null, 'backUrl' => null, 'backLabel' => null])
<div class="page-head" data-reveal>
    <div>
        @if ($backUrl)
            <div class="crumb"><a href="{{ $backUrl }}"><i class="fa-solid fa-arrow-left me-1"></i>{{ $backLabel }}</a> / {{ $crumb }}</div>
        @endif
        <h1>{{ $title }}</h1>
        @if ($text)<p>{{ $text }}</p>@endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="d-flex gap-2 flex-wrap align-items-center">{{ $slot }}</div>
    @endif
</div>
