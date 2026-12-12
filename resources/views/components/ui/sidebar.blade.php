@php($items = config('navigation.items'))
<aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col gap-6 border-e border-outline-variant/40 bg-card px-4 py-6 lg:flex">
    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 px-2">
        <span class="inline-flex size-10 items-center justify-center rounded-input bg-primary text-on-primary">
            <x-ui.icon name="account_balance_wallet" />
        </span>
        <span class="type-headline-md text-on-surface">FincKer</span>
    </a>

    <x-ui.button icon="add" class="w-full" onclick="window.dispatchEvent(new CustomEvent('open-transaction-sheet'))">Tambah transaksi</x-ui.button>

    <nav class="flex flex-col gap-1">
        @foreach ($items as $item)
            @php($active = request()->routeIs(...$item['match']))
            <a href="{{ route($item['route']) }}" wire:navigate
                class="flex items-center gap-3 rounded-input px-3 py-2.5 type-label-lg transition {{ $active ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container' }}">
                <x-ui.icon :name="$item['icon']" :filled="$active" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="mt-auto flex items-center gap-3 rounded-tile bg-surface-container-low p-3">
        <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-primary-container text-on-primary-container type-label-lg">
            {{ auth()->user()->initials() }}
        </span>
        <div class="min-w-0 flex-1">
            <p class="type-label-lg truncate text-on-surface">{{ auth()->user()->name }}</p>
            <p class="type-label-sm truncate text-on-surface-variant">{{ auth()->user()->email }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Keluar" class="inline-flex size-9 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container">
                <x-ui.icon name="logout" />
            </button>
        </form>
    </div>
</aside>