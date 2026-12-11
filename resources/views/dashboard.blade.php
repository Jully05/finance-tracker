<x-layouts::app :title="__('Dashboard')">
    <div class="flex w-full flex-1 flex-col gap-6">

        <div class="rounded-xl bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white">
            <p class="text-sm opacity-80">Saldo saat ini</p>
            <p class="mt-1 text-3xl font-bold">Rp {{ number_format($balance, 0, ',', '.') }}</p>
            <div class="mt-4 flex gap-3">
                <flux:button :href="route('incomes.index')" size="sm">+ Pemasukan</flux:button>
                <flux:button :href="route('expenses.index')" size="sm">+ Pengeluaran</flux:button>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <p class="text-sm text-neutral-500">Pemasukan {{ $monthLabel }}</p>
                <p class="mt-1 text-xl font-semibold text-green-600">Rp {{ number_format($monthIncome, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <p class="text-sm text-neutral-500">Pengeluaran {{ $monthLabel }}</p>
                <p class="mt-1 text-xl font-semibold text-red-600">Rp {{ number_format($monthExpense, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <flux:heading size="lg" class="mb-3">Pengeluaran per kategori</flux:heading>
                @forelse ($byCategory as $row)
                    <div class="flex justify-between border-b border-neutral-200 py-2 text-sm last:border-0 dark:border-neutral-700">
                        <span>{{ $row->category?->name ?? 'Tanpa kategori' }}</span>
                        <span>Rp {{ number_format($row->total, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-neutral-500">Belum ada pengeluaran bulan ini.</p>
                @endforelse
            </div>

            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                <flux:heading size="lg" class="mb-3">Transaksi terbaru</flux:heading>
                @forelse ($recent as $trx)
                    <div class="flex justify-between border-b border-neutral-200 py-2 text-sm last:border-0 dark:border-neutral-700">
                        <div>
                            <p>{{ $trx->description ?? ($trx->type === 'income' ? 'Pemasukan' : ($trx->category?->name ?? 'Pengeluaran')) }}</p>
                            <p class="text-xs text-neutral-500">{{ $trx->transaction_date->format('d M Y') }}</p>
                        </div>
                        <span class="{{ $trx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-neutral-500">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-layouts::app>