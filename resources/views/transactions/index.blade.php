<x-layouts::app :title="__('Transaksi')">
    <div class="flex flex-col gap-5">
        <h1 class="type-headline-lg text-on-surface">Transaksi</h1>

        <div class="grid grid-cols-3 gap-1 rounded-full bg-surface-container p-1">
            @foreach ([null => 'Semua', 'income' => 'Pemasukan', 'expense' => 'Pengeluaran'] as $key => $label)
                <a href="{{ route('transactions.index', array_filter(['type' => $key])) }}" wire:navigate
                    class="rounded-full py-2.5 text-center type-label-lg transition {{ $type === $key && ! $activeCategory ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="-mx-5 flex gap-2 overflow-x-auto px-5 [scrollbar-width:none] lg:mx-0 lg:flex-wrap lg:px-0">
            @foreach ($categories as $category)
                <x-ui.chip :href="route('transactions.index', ['category' => $category->id])"
                    :active="(string) $activeCategory === (string) $category->id">{{ $category->name }}</x-ui.chip>
            @endforeach
        </div>

        @forelse ($groups as $group)
            <section>
                <h2 class="mb-2 type-label-lg text-on-surface-variant">{{ $group['label'] }}</h2>
                <x-ui.card class="divide-y divide-outline-variant/40" padding="px-4 py-1">
                    @foreach ($group['items'] as $transaction)
                        <x-ui.transaction-row :transaction="$transaction" :show-date="false" />
                    @endforeach
                </x-ui.card>
            </section>
        @empty
            <x-ui.card class="py-8 text-center type-body-md text-on-surface-variant">
                Belum ada transaksi yang cocok.
            </x-ui.card>
        @endforelse

        @if ($transactions->onFirstPage() === false || $transactions->hasMorePages())
            <div class="flex items-center justify-between">
                @if (! $transactions->onFirstPage())
                    <x-ui.button variant="outline" size="sm" icon="arrow_back" :href="$transactions->previousPageUrl()">Sebelumnya</x-ui.button>
                @else
                    <span></span>
                @endif

                @if ($transactions->hasMorePages())
                    <x-ui.button variant="outline" size="sm" :href="$transactions->nextPageUrl()">Berikutnya</x-ui.button>
                @endif
            </div>
        @endif
    </div>
</x-layouts::app>