@props(['label', 'value', 'icon', 'tone' => 'blue', 'trend' => null, 'dir' => 'up', 'count' => null, 'prefix' => ''])
<div class="stat-card tone-{{ $tone }}">
    <div class="d-flex justify-content-between align-items-start">
        <span class="label">{{ $label }}</span>
        <span class="icon-soft" style="width:42px;height:42px"><i class="fa-solid {{ $icon }}"></i></span>
    </div>
    <div class="value" @if($count !== null) data-count="{{ $count }}" data-prefix="{{ $prefix }}" @endif>{{ $value }}</div>
    @if ($trend)
        <span class="trend {{ $dir }}"><i class="fa-solid {{ $dir === 'up' ? 'fa-arrow-trend-up' : ($dir === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i> {{ $trend }}</span>
    @endif
</div>
