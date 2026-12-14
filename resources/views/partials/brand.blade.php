<a href="{{ $href ?? route('home') }}" class="brand" aria-label="{{ config('site.name') }} home">
    <span class="brand-mark">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 4v4a7 7 0 0 0 14 0V4"/><path d="M12 3v18"/><path d="M8.5 21h7"/>
        </svg>
    </span>
    <span>{{ config('site.name') }}@isset($sub)<small>{{ $sub }}</small>@endisset</span>
</a>
