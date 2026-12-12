@php($items = config('navigation.items'))
@php($mid = (int) ceil(count($items) / 2))
<nav class="fixed inset-x-0 bottom-0 z-40 px-4 lg:hidden" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom))">
    <div class="mx-auto flex max-w-md items-center justify-between rounded-card border border-outline-variant/40 bg-card/95 px-2 py-2 shadow-soft backdrop-blur">
        @foreach ($items as $i => $item)
            @if ($i === $mid)
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-transaction-sheet'))" aria-label="Tambah transaksi"
                    class="-mt-9 inline-flex size-14 shrink-0 items-center justify-center rounded-full bg-primary text-on-primary shadow-soft ring-4 ring-background transition active:scale-95">
                    <x-ui.icon name="add" class="text-[28px]" />
                </button>
            @endif

            @php($active = request()->routeIs(...$item['match']))
            <a href="{{ route($item['route']) }}" wire:navigate
                class="flex w-16 flex-col items-center gap-0.5 py-1 type-label-sm {{ $active ? 'text-primary' : 'text-on-surface-variant' }}">
                <x-ui.icon :name="$item['icon']" :filled="$active" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
</nav>