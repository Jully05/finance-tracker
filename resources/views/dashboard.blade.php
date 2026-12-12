<x-layouts::app :title="__('Beranda')">
    <div class="flex flex-col gap-6">

        <header class="flex items-center gap-3">
            <span class="inline-flex size-12 items-center justify-center rounded-full bg-primary-container text-on-primary-container type-title-md">
                {{ auth()->user()->initials() }}
            </span>
            <div>
                <p class="type-label-md text-on-surface-variant">{{ $greeting }},</p>
                <p class="type-headline-md text-on-surface">{{ $firstName }}</p>
            </div>
        </header>

        <div class="flex flex-col gap-6 lg:grid lg:grid-cols-5 lg:items-start">

            <div class="flex flex-col gap-4 lg:col-span-2">
                <section class="rounded-card bg-gradient-to-br from-primary to-primary-container p-6 text-on-primary shadow-soft">
                    <div class="flex items-center justify-between">
                        <p class="type-label-lg opacity-90">Saldo saat ini</p>
                            
                        <span class="rounded-full bg-white/20 px-3 py-1 type-label-md">{{ $monthLabel }}</span>
                    </div>
                    <p class="type-display-lg-mobile mt-3 lg:type-display-lg">
                        <x-ui.amount :value="$balance" />
                    </p>
                    @if ($budget)
                        @php($percent = min(100, (int) round($monthExpense / $budget * 100)))
                        <div class="mt-5">
                            <div class="flex items-center justify-between gap-2 type-label-md">
                                <span class="opacity-90">Batas pengeluaran</span>
                                <span><x-ui.amount :value="$monthExpense" /> / <x-ui.amount :value="$budget" /></span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-on-primary/25">
                                <div class="h-full rounded-full bg-on-primary" style="width: {{ $percent }}%"></div>
                            </div>
                            @if ($monthExpense > $budget)
                                <p class="mt-2 type-label-sm text-red-400">Melebihi batas sebesar <x-ui.amount :value="$monthExpense - $budget" /></p>
                            @endif
                        </div>
                    @else
                        <a href="{{ route('account.show') }}" wire:navigate class="mt-4 inline-flex type-label-md underline opacity-90">
                            Atur batas pengeluaran bulanan
                        </a>
                    @endif
                </section>

                <div class="grid grid-cols-2 gap-3">
                    <x-ui.card>
                        <div class="flex items-center justify-between">
                            <p class="type-label-md text-on-surface-variant">Pemasukan</p>
                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-success-container text-on-success-container">
                                <x-ui.icon name="south_west" class="text-[18px]" />
                            </span>
                        </div>
                        <p class="type-title-lg mt-2 truncate text-on-surface"><x-ui.amount :value="$monthIncome" /></p>
                    </x-ui.card>

                    <x-ui.card>
                        <div class="flex items-center justify-between">
                            <p class="type-label-md text-on-surface-variant">Pengeluaran</p>
                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-error-container text-on-error-container">
                                <x-ui.icon name="north_east" class="text-[18px]" />
                            </span>
                        </div>
                        <p class="type-title-lg mt-2 truncate text-on-surface"><x-ui.amount :value="$monthExpense" /></p>
                    </x-ui.card>
                </div>
            </div>

            <section class="flex flex-col gap-4 lg:col-span-3">
                <div class="-mx-5 flex gap-2 overflow-x-auto px-5 [scrollbar-width:none] lg:mx-0 lg:flex-wrap lg:px-0">
                    <x-ui.chip :href="route('dashboard')" :active="! $activeCategory">Semua</x-ui.chip>
                    @foreach ($categories as $category)
                        <x-ui.chip :href="route('dashboard', ['category' => $category->id])"
                            :active="(string) $activeCategory === (string) $category->id">{{ $category->name }}</x-ui.chip>
                    @endforeach
                </div>

                <div class="flex items-center justify-between">
                    <h2 class="type-title-lg text-on-surface">Transaksi terbaru</h2>
                    <a href="{{ route('transactions.index') }}" wire:navigate class="type-label-lg text-primary">Lihat semua</a>
                </div>

                <x-ui.card class="divide-y divide-outline-variant/40" padding="px-4 py-1">
                    @forelse ($recent as $transaction)
                        <x-ui.transaction-row :transaction="$transaction" />
                    @empty
                        <p class="py-8 text-center type-body-md text-on-surface-variant">Belum ada transaksi.</p>
                    @endforelse
                </x-ui.card>
            </section>
        </div>
    </div>
</x-layouts::app>