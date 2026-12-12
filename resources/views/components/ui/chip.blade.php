@props(['active' => false, 'icon' => null, 'href' => null])
@php
    $classes = 'inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full px-4 type-label-lg transition active:scale-95 '
        . ($active
            ? 'bg-primary text-on-primary'
            : 'border border-outline-variant/60 bg-card text-on-surface-variant hover:bg-surface-container');
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-[18px]" />@endif
        {{ $slot }}
    </a>
@else
    <button type="button" {{ $attributes->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-[18px]" />@endif
        {{ $slot }}
    </button>
@endif