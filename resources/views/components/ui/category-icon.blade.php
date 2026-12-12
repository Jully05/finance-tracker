@props(['name' => null, 'income' => false, 'size' => 'md', 'icon' => null])
@php
    $map = [
        'makan' => ['restaurant', 'bg-cat-food/15 text-cat-food'],
        'minum' => ['local_cafe', 'bg-cat-coffee/15 text-cat-coffee'],
        'belanja' => ['shopping_bag', 'bg-cat-shopping/15 text-cat-shopping'],
        'transport' => ['directions_subway', 'bg-cat-transport/15 text-cat-transport'],
        'tagihan' => ['receipt_long', 'bg-cat-bills/15 text-cat-bills'],
        'hiburan' => ['celebration', 'bg-cat-fun/15 text-cat-fun'],
        'lainnya' => ['more_horiz', 'bg-secondary-container text-on-secondary-container'],
    ];

    [$glyph, $tint] = $income
        ? ['payments', 'bg-success-container text-on-success-container']
        : ($map[strtolower((string) $name)] ?? ['sell', 'bg-secondary-container text-on-secondary-container']);

    if ($icon && ! $income) {
        $glyph = $icon;
    }

    $box = $size === 'lg' ? 'size-14 rounded-tile' : 'size-11 rounded-input';
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center', $box, $tint]) }}>
    <x-ui.icon :name="$glyph" />
</span>