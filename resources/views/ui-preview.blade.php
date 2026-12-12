<x-layouts::app title="UI preview">
    <div class="mx-auto flex w-full max-w-md flex-col gap-5">
        <h1 class="type-headline-lg text-on-surface">Preview komponen</h1>

        <x-ui.card>
            <p class="type-label-md text-on-surface-variant">Saldo bulan ini</p>
            <p class="type-display-lg-mobile text-primary"><x-ui.amount :value="3420500" /></p>
        </x-ui.card>

        <div class="flex gap-2 overflow-x-auto">
            <x-ui.chip :active="true">Semua</x-ui.chip>
            <x-ui.chip icon="restaurant">Makan</x-ui.chip>
            <x-ui.chip icon="local_cafe">Minum</x-ui.chip>
        </div>

        <x-ui.card class="divide-y divide-outline-variant/40" padding="px-4 py-1">
            <div class="flex items-center gap-3 py-3">
                <x-ui.category-icon name="Makan" />
                <p class="type-title-md flex-1 text-on-surface">Makan siang</p>
                <x-ui.amount :value="25000" :sign="true" type="expense" class="type-title-md" />
            </div>
            <div class="flex items-center gap-3 py-3">
                <x-ui.category-icon name="Minum" />
                <p class="type-title-md flex-1 text-on-surface">Kopi</p>
                <x-ui.amount :value="18000" :sign="true" type="expense" class="type-title-md" />
            </div>
            <div class="flex items-center gap-3 py-3">
                <x-ui.category-icon :income="true" />
                <p class="type-title-md flex-1 text-on-surface">Gaji</p>
                <x-ui.amount :value="5000000" :sign="true" type="income" class="type-title-md" />
            </div>
        </x-ui.card>

        <x-ui.input name="demo" label="Jumlah" icon="payments" placeholder="0" />

        <div class="flex flex-wrap gap-2">
            <x-ui.button>Simpan</x-ui.button>
            <x-ui.button variant="tonal">Batal</x-ui.button>
            <x-ui.button variant="outline" icon="add">Tambah</x-ui.button>
        </div>
    </div>
</x-layouts::app>