@props(['padding' => 'p-4'])
<div {{ $attributes->class(['rounded-card border border-outline-variant/40 bg-card shadow-soft', $padding]) }}>
    {{ $slot }}
</div>