@props(['name', 'label' => null, 'icon' => null, 'type' => 'text'])
@php($isPassword = $type === 'password')
<div class="grid gap-2" @if ($isPassword) x-data="{ show: false }" @endif>
    @if ($label)
        <label for="{{ $name }}" class="type-label-lg text-on-surface">{{ $label }}</label>
    @endif
    <div class="relative">
        @if ($icon)
            <x-ui.icon :name="$icon" class="pointer-events-none absolute start-4 top-1/2 -translate-y-1/2 text-on-surface-variant" />
        @endif
        <input id="{{ $name }}" name="{{ $name }}"
            @if ($isPassword) type="password" x-bind:type="show ? 'text' : 'password'" @else type="{{ $type }}" @endif
            {{ $attributes->class([
                'h-12 w-full rounded-input border border-outline-variant bg-surface-container-low type-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:outline-2 focus:outline-primary',
                $icon ? 'ps-12' : 'ps-4',
                $isPassword ? 'pe-12' : 'pe-4',
            ]) }} />
        @if ($isPassword)
            <button type="button" x-on:click="show = ! show" aria-label="Tampilkan atau sembunyikan password"
                class="absolute end-2 top-1/2 inline-flex size-9 -translate-y-1/2 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container">
                <x-ui.icon name="visibility" x-text="show ? 'visibility_off' : 'visibility'" />
            </button>
        @endif
    </div>
    @error($name)
        <p class="type-label-md text-error">{{ $message }}</p>
    @enderror
</div>