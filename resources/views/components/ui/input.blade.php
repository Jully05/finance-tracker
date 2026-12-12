@props(['name', 'label' => null, 'icon' => null, 'type' => 'text'])
<div class="grid gap-2">
    @if ($label)
        <label for="{{ $name }}" class="type-label-lg text-on-surface">{{ $label }}</label>
    @endif
    <div class="relative">
        @if ($icon)
            <x-ui.icon :name="$icon" class="pointer-events-none absolute start-4 top-1/2 -translate-y-1/2 text-on-surface-variant" />
        @endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            {{ $attributes->class([
                'h-12 w-full rounded-input border border-outline-variant bg-surface-container-low pe-4 type-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:outline-2 focus:outline-primary',
                $icon ? 'ps-12' : 'ps-4',
            ]) }} />
    </div>
    @error($name)
        <p class="type-label-md text-error">{{ $message }}</p>
    @enderror
</div>