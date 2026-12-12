@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null, 'type' => 'button'])
@php
    $variants = [
        'primary' => 'bg-primary text-on-primary shadow-soft hover:opacity-90',
        'tonal' => 'bg-secondary-container text-on-secondary-container hover:opacity-90',
        'outline' => 'border border-outline-variant text-on-surface hover:bg-surface-container-low',
        'ghost' => 'text-primary hover:bg-surface-container',
    ];
    $sizes = [
        'md' => 'h-12 px-6 type-label-lg',
        'sm' => 'h-9 px-4 type-label-md',
    ];
    $classes = 'inline-flex items-center justify-center gap-2 rounded-full transition active:scale-[0.98] disabled:opacity-50 '
        . $variants[$variant] . ' ' . $sizes[$size];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-[20px]" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-[20px]" />@endif
        {{ $slot }}
    </button>
@endif