<x-layouts::app :title="__('Analitik')">
    <div class="mx-auto flex w-full flex-col gap-5 lg:max-w-3xl">
        <h1 class="type-headline-lg text-on-surface">Analitik</h1>

        <div class="grid grid-cols-3 gap-1 rounded-full bg-surface-container p-1">
            @foreach (['week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun'] as $key => $name)
                <a href="{{ route('analytics.index', ['period' => $key]) }}" wire:navigate
                    class="rounded-full py-2.5 text-center type-label-lg transition {{ $period === $key ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant' }}">{{ $name }}</a>
            @endforeach
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('analytics.index', ['period' => $period, 'offset' => $offset - 1]) }}" wire:navigate
                aria-label="Periode sebelumnya"
                class="inline-flex size-10 items-center justify-center rounded-full text-on-surface hover:bg-surface-container">
                <x-ui.icon name="chevron_left" />
            </a>
            <p class="type-title-md text-on-surface">{{ $label }}</p>
            @if ($offset < 0)
                <a href="{{ route('analytics.index', array_filter(['period' => $period, 'offset' => $offset + 1 ?: null])) }}" wire:navigate
                    aria-label="Periode berikutnya"
                    class="inline-flex size-10 items-center justify-center rounded-full text-on-surface hover:bg-surface-container">
                    <x-ui.icon name="chevron_right" />
                </a>
            @else
                <span class="inline-flex size-10 items-center justify-center rounded-full text-on-surface-variant opacity-40">
                    <x-ui.icon name="chevron_right" />
                </span>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.card>
                <p class="type-label-md text-on-surface-variant">Pemasukan</p>
                <p class="type-title-lg mt-1 truncate text-success"><x-ui.amount :value="$totalIncome" /></p>
            </x-ui.card>
            <x-ui.card>
                <p class="type-label-md text-on-surface-variant">Pengeluaran</p>
                <p class="type-title-lg mt-1 truncate text-error"><x-ui.amount :value="$totalExpense" /></p>
            </x-ui.card>
        </div>

        <x-ui.card>
            <h2 class="type-title-lg mb-4 text-on-surface">Pengeluaran per kategori</h2>

            @if ($breakdown->isEmpty())
                <p class="py-6 text-center type-body-md text-on-surface-variant">Belum ada pengeluaran pada periode ini.</p>
            @else
                <div class="flex flex-col items-center gap-6 sm:flex-row">
                    <div class="relative size-44 shrink-0">
                        <svg viewBox="0 0 42 42" class="size-full" role="img" aria-label="Grafik donat pengeluaran per kategori">
                            <circle cx="21" cy="21" r="15.9155" fill="none" stroke="var(--surface-container-high)" stroke-width="5" />
                            @php($cum = 0)
                            @foreach ($breakdown as $row)
                                <circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $row['color'] }}" stroke-width="5"
                                    stroke-dasharray="{{ $row['share'] }} {{ 100 - $row['share'] }}"
                                    stroke-dashoffset="{{ 25 - $cum }}" />
                                @php($cum += $row['share'])
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center">
                            <span class="type-label-sm text-on-surface-variant">Total</span>
                            <span class="type-title-md text-on-surface"><x-ui.amount :value="$totalExpense" /></span>
                        </div>
                    </div>

                    <ul class="w-full flex-1 divide-y divide-outline-variant/40">
                        @foreach ($breakdown as $row)
                            <li class="flex items-center gap-3 py-2.5">
                                <span class="size-3 shrink-0 rounded-full" style="background: {{ $row['color'] }}"></span>
                                <span class="min-w-0 flex-1 truncate type-body-md text-on-surface">{{ $row['name'] }}</span>
                                <span class="type-label-md text-on-surface-variant">{{ $row['percent'] }}%</span>
                                <x-ui.amount :value="$row['total']" class="w-28 text-end type-label-lg text-on-surface" />
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="type-title-lg text-on-surface">{{ $chartTitle }}</h2>
                    <p class="type-label-md text-on-surface-variant">
                        Rata-rata <x-ui.amount :value="$average" /> / {{ $unitLabel }}
                    </p>
                </div>
                @if ($peak)
                    <span class="shrink-0 rounded-full bg-secondary-container px-3 py-1 type-label-md text-on-secondary-container">
                        Puncak <x-ui.amount :value="$peak['value']" />
                    </span>
                @endif
            </div>

            <div class="mt-6 flex h-36 items-end gap-1.5">
                @foreach ($bars as $bar)
                    @php($isPeak = $peak && $bar['label'] === $peak['label'])
                    <div class="flex-1 rounded-t-lg {{ $isPeak ? 'bg-primary' : 'bg-primary/25' }}"
                        style="height: {{ $bar['value'] > 0 ? max(6, round($bar['value'] / $maxBar * 100)) : 3 }}%"></div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-1.5">
                @foreach ($bars as $bar)
                    <span class="min-w-0 flex-1 truncate text-center type-label-sm text-on-surface-variant">{{ $bar['label'] }}</span>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>