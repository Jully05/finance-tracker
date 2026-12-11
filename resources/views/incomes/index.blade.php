<x-layouts::app :title="__('Pemasukan')">
    <div class="flex w-full flex-1 flex-col gap-6">
        <flux:heading size="xl">Pemasukan</flux:heading>

        @if (session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('incomes.store') }}" class="flex max-w-md flex-col gap-4">
            @csrf
            <flux:input name="amount" label="Jumlah (Rp)" type="number" min="1" :value="old('amount')" required />
            <flux:input name="description" label="Keterangan" type="text" :value="old('description')" />
            <flux:input name="transaction_date" label="Tanggal" type="date" :value="old('transaction_date', now()->toDateString())" required />
            <flux:button type="submit" variant="primary">Simpan</flux:button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-neutral-200 dark:border-neutral-700">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Keterangan</th>
                        <th class="p-3 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($incomes as $income)
                        <tr class="border-b border-neutral-200 last:border-0 dark:border-neutral-700">
                            <td class="p-3">{{ $income->transaction_date->format('d M Y') }}</td>
                            <td class="p-3">{{ $income->description ?? '-' }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-3 text-center text-neutral-500">Belum ada pemasukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>