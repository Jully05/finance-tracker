@props(['value', 'sign' => false, 'type' => null])
@php
    $v = (int) $value;
    $prefix = $sign ? ($type === 'income' ? '+' : '-') : ($v < 0 ? '-' : '');
    $color = $type === 'income' ? 'text-success' : '';
@endphp
<span {{ $attributes->class(['tabular-nums', $color]) }}>{{ $prefix }}Rp {{ number_format(abs($v), 0, ',', '.') }}</span>