@props(['status'])
<span {{ $attributes->merge(['class' => 'badge-x '.\App\Support\DemoData::badge($status)]) }}>{{ $status }}</span>
