<x-layouts::app :title="__('Profil')">
    <div class="mx-auto flex w-full flex-col gap-6 lg:max-w-xl">
        <h1 class="type-headline-lg text-on-surface">Profil</h1>

        <x-ui.card class="flex items-center gap-4">
            <span class="inline-flex size-16 shrink-0 items-center justify-center rounded-full bg-primary-container text-on-primary-container type-headline-md">
                {{ $user->initials() }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="type-title-lg truncate text-on-surface">{{ $user->name }}</p>
                <p class="type-body-md truncate text-on-surface-variant">{{ $user->email }}</p>
            </div>
            <x-ui.button variant="tonal" size="sm" :href="route('profile.edit')">Ubah</x-ui.button>
        </x-ui.card>

        <section class="flex flex-col gap-2">
            <h2 class="type-label-lg text-on-surface-variant">Preferensi</h2>

            <x-ui.card class="divide-y divide-outline-variant/40" padding="px-4 py-1">
                <div class="flex items-center gap-3 py-3">
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                        <x-ui.icon name="payments" />
                    </span>
                    <span class="flex-1 type-title-md text-on-surface">Mata uang</span>
                    <span class="type-body-md text-on-surface-variant">Rupiah (Rp)</span>
                </div>

                <div class="py-3"
                    x-data="{ editing: {{ $errors->has('monthly_budget') ? 'true' : 'false' }}, value: @js((string) old('monthly_budget', $user->monthly_budget ?? '')) }">
                    <button type="button" x-on:click="editing = ! editing" class="flex w-full items-center gap-3 text-start">
                        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                            <x-ui.icon name="savings" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block type-title-md text-on-surface">Batas pengeluaran bulanan</span>
                            <span class="block type-label-md text-on-surface-variant">
                                {{ $user->monthly_budget ? 'Rp '.number_format($user->monthly_budget, 0, ',', '.') : 'Belum diatur' }}
                            </span>
                        </span>
                        <x-ui.icon name="chevron_right" class="text-on-surface-variant transition" x-bind:class="editing && 'rotate-90'" />
                    </button>

                    <form x-show="editing" x-cloak method="POST" action="{{ route('account.budget') }}" class="mt-4 flex flex-col gap-3">
                        @csrf
                        @method('PUT')
                        <x-ui.input name="monthly_budget" label="Batas per bulan (Rp)" type="number" icon="payments"
                            inputmode="numeric" min="0" placeholder="Contoh: 2500000" x-model="value" />
                        <p class="type-label-sm text-on-surface-variant">Kosongkan lalu simpan untuk menonaktifkan batas.</p>
                        <x-ui.button type="submit" size="sm" class="self-start">Simpan</x-ui.button>
                    </form>
                </div>

                <div class="flex items-center gap-3 py-3" x-data>
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                        <x-ui.icon name="dark_mode" />
                    </span>
                    <span class="flex-1 type-title-md text-on-surface">Mode gelap</span>
                    <button type="button" role="switch" aria-label="Mode gelap"
                        x-bind:aria-checked="$flux.dark" x-on:click="$flux.dark = ! $flux.dark"
                        class="relative h-7 w-12 shrink-0 rounded-full transition"
                        :class="$flux.dark ? 'bg-primary' : 'bg-outline-variant'">
                        <span class="absolute left-0.5 top-0.5 size-6 rounded-full bg-white shadow-soft transition-transform"
                            :class="$flux.dark ? 'translate-x-5' : ''"></span>
                    </button>
                </div>
            </x-ui.card>
        </section>

        <section class="flex flex-col gap-2">
            <h2 class="type-label-lg text-on-surface-variant">Akun</h2>

            <x-ui.card class="divide-y divide-outline-variant/40" padding="px-4 py-1">
                <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center gap-3 py-3">
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                        <x-ui.icon name="manage_accounts" />
                    </span>
                    <span class="flex-1 type-title-md text-on-surface">Pengaturan akun</span>
                    <x-ui.icon name="chevron_right" class="text-on-surface-variant" />
                </a>
            </x-ui.card>
        </section>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button type="submit" variant="outline" icon="logout" class="w-full text-error">Keluar dari FincKer</x-ui.button>
        </form>
    </div>
</x-layouts::app>