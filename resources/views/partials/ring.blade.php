<div class="ring-wrap" style="{{ isset($size) ? "width:{$size}px;height:{$size}px" : '' }}">
    <svg viewBox="0 0 120 120" aria-hidden="true">
        <defs><linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2563eb"/><stop offset=".6" stop-color="#7c3aed"/><stop offset="1" stop-color="#06b6d4"/></linearGradient></defs>
        <circle class="ring-bg" cx="60" cy="60" r="50" fill="none" stroke-width="12"/>
        <circle class="ring-fg" cx="60" cy="60" r="50" fill="none" stroke-width="12" data-progress="{{ $progress }}"/>
    </svg>
    <div class="ring-center"><div><strong>{{ $value }}</strong><span>{{ $label }}</span></div></div>
</div>
