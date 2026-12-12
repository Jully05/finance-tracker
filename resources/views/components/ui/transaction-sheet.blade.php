@php
    $sheetUser = auth()->user();
    $sheetUser->ensureDefaultCategories();
    $sheetCategories = $sheetUser->orderedCategories()->get();
    $oldCategoryId = old('category_id') ? (int) old('category_id') : null;
@endphp

<div
    x-data="{
        open: false,
        view: 'form',
        type: @js(old('type', 'expense')),
        amount: @js((string) old('amount', '')),
        categoryId: @js($oldCategoryId),
        categoryName: @js($sheetCategories->firstWhere('id', $oldCategoryId)?->name),
        note: @js((string) old('description', '')),
        date: @js(old('transaction_date', now()->toDateString())),
        get formatted() { return this.amount ? new Intl.NumberFormat('id-ID').format(this.amount) : '0'; },
        get canSave() { return Number(this.amount) > 0 && (this.type === 'income' || this.categoryId !== null); },
        press(d) { if (this.amount.length + d.length <= 12) this.amount = (this.amount + d).replace(/^0+/, ''); },
        erase() { this.amount = this.amount.slice(0, -1); },
        show() { this.view = 'form'; this.open = true; },
        hide() { this.open = false; },
        pick(id, name) { this.categoryId = id; this.categoryName = name; },
        editId: @js(old('edit_id') ? (int) old('edit_id') : null),
        today: @js(now()->toDateString()),
        storeUrl: @js(route('transactions.store')),
        baseUrl: @js(url('transaksi')),
        get action() { return this.editId ? `${this.baseUrl}/${this.editId}` : this.storeUrl; },
        start(detail) {
            const t = detail?.transaction;
            if (t) {
                this.editId = t.id;
                this.type = t.type;
                this.amount = String(t.amount);
                this.categoryId = t.category_id ?? null;
                this.categoryName = t.category_name ?? null;
                this.note = t.description ?? '';
                this.date = t.transaction_date;
            } else {
                this.editId = null;
                this.type = 'expense';
                this.amount = '';
                this.categoryId = null;
                this.categoryName = null;
                this.note = '';
                this.date = this.today;
            }
            this.show();
        },
        icons: @js(\App\Models\Category::ICONS),
        names: @js($sheetCategories->pluck('name')->values()),
        search: '',
        extra: [],
        creating: false,
        newName: '',
        newIcon: @js(\App\Models\Category::ICONS[0]),
        createError: '',
        saving: false,
        matches(name) { return name.toLowerCase().includes(this.search.trim().toLowerCase()); },
        get noMatch() {
            return this.search.trim() !== '' && ![...this.names, ...this.extra.map(c => c.name)].some(n => this.matches(n));
        },
        async createCategory() {
            if (this.newName.trim() === '' || this.saving) return;
            this.saving = true;
            this.createError = '';
            try {
                const res = await fetch(@js(route('categories.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @js(csrf_token()),
                    },
                    body: JSON.stringify({ name: this.newName.trim(), icon: this.newIcon }),
                });
                const json = await res.json();
                if (!res.ok) {
                    this.createError = json.errors?.name?.[0] ?? json.errors?.icon?.[0] ?? 'Gagal membuat kategori.';
                    return;
                }
                this.extra.push(json);
                this.pick(json.id, json.name);
                this.newName = '';
                this.search = '';
                this.creating = false;
            } catch (e) {
                this.createError = 'Gagal membuat kategori.';
            } finally {
                this.saving = false;
            }
        },
    }"
    x-init="@if ($errors->any() && old('transaction_date')) show() @endif"
    x-on:open-transaction-sheet.window="start($event.detail)"
    x-on:keydown.escape.window="hide()"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
>
    <div x-show="open" x-cloak class="fixed inset-0 z-50" role="dialog" aria-modal="true" aria-label="Tambah transaksi">
        <div x-show="open" x-transition.opacity class="absolute inset-0 bg-black/50" x-on:click="hide()"></div>

        <div x-show="open"
            x-transition:enter="transition duration-[250ms] ease-[cubic-bezier(0.2,0,0,1)]"
            x-transition:enter-start="translate-y-full lg:translate-y-4 lg:opacity-0"
            x-transition:enter-end="translate-y-0 lg:opacity-100"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-start="translate-y-0 lg:opacity-100"
            x-transition:leave-end="translate-y-full lg:translate-y-4 lg:opacity-0"
            class="absolute inset-x-0 bottom-0 mx-auto flex max-h-[92svh] w-full max-w-md flex-col rounded-t-[28px] bg-card shadow-soft lg:inset-y-0 lg:my-auto lg:h-fit lg:rounded-card">

            {{-- ===== Tampilan 1: form transaksi ===== --}}
            <div x-show="view === 'form'" class="flex min-h-0 flex-1 flex-col">
                <div class="mx-auto mt-3 h-1 w-10 rounded-full bg-outline-variant lg:hidden"></div>
                <div class="flex items-center justify-between px-5 pb-2 pt-3">
                    <h2 class="type-title-lg text-on-surface" x-text="editId ? 'Ubah transaksi' : 'Tambah transaksi'"></h2>
                    <button type="button" x-on:click="hide()" aria-label="Tutup"
                        class="inline-flex size-9 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container">
                        <x-ui.icon name="close" />
                    </button>
                </div>

                <form method="POST" action="{{ route('transactions.store') }}"
                    class="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto px-5"
                    style="padding-bottom: max(1.25rem, env(safe-area-inset-bottom))"
                    x-bind:action="action">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" x-bind:disabled="editId === null">
                    <input type="hidden" name="edit_id" x-bind:value="editId" x-bind:disabled="editId === null">
                    <input type="hidden" name="type" x-bind:value="type">
                    <input type="hidden" name="amount" x-bind:value="amount">
                    <input type="hidden" name="category_id" x-bind:value="type === 'expense' ? (categoryId ?? '') : ''">

                    @if ($errors->any())
                        <div class="rounded-input bg-error-container px-4 py-3 type-body-md text-on-error-container">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-1 rounded-full bg-surface-container p-1">
                        <button type="button" x-on:click="type = 'expense'"
                            class="rounded-full py-2.5 type-label-lg transition"
                            :class="type === 'expense' ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant'">Pengeluaran</button>
                        <button type="button" x-on:click="type = 'income'"
                            class="rounded-full py-2.5 type-label-lg transition"
                            :class="type === 'income' ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant'">Pemasukan</button>
                    </div>

                    <div class="text-center">
                        <p class="type-label-md text-on-surface-variant">Jumlah (Rp)</p>
                        <div class="mt-1 flex items-baseline justify-center gap-1 lg:hidden">
                            <span class="type-title-lg text-on-surface-variant">Rp</span>
                            <span class="type-display-lg-mobile tabular-nums text-on-surface" x-text="formatted"></span>
                        </div>
                        <input type="text" inputmode="numeric" autocomplete="off" placeholder="0" aria-label="Jumlah"
                            x-model="amount" x-on:input="amount = amount.replace(/\D/g, '').replace(/^0+/, '')"
                            class="mt-2 hidden h-14 w-full rounded-input border border-outline-variant bg-surface-container-low text-center type-headline-lg tabular-nums text-on-surface focus:border-primary focus:outline-2 focus:outline-primary lg:block">
                    </div>

                    <button type="button" x-show="type === 'expense'" x-on:click="view = 'categories'"
                        class="flex items-center gap-3 rounded-tile border border-outline-variant/60 bg-surface-container-low p-3 text-start">
                        <span>
                            <span x-show="categoryId === null" class="inline-flex size-11 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                                <x-ui.icon name="category" />
                            </span>
                            @foreach ($sheetCategories as $category)
                                <span x-show="categoryId === {{ $category->id }}">
                                    <x-ui.category-icon :name="$category->name" :icon="$category->icon" />
                                </span>
                            @endforeach
                            <template x-for="c in extra" :key="c.id">
                                <span x-show="categoryId === c.id" class="inline-flex size-11 items-center justify-center rounded-input bg-secondary-container text-on-secondary-container">
                                    <span class="material-symbols-outlined" x-text="c.icon"></span>
                                </span>
                            </template>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block type-label-md text-on-surface-variant">Kategori</span>
                            <span class="block truncate type-title-md text-on-surface" x-text="categoryName || 'Pilih kategori'"></span>
                        </span>
                        <x-ui.icon name="chevron_right" class="text-on-surface-variant" />
                    </button>

                    <div class="grid grid-cols-5 gap-3">
                        <div class="col-span-5">
                            <x-ui.input name="transaction_date" type="date" required x-model="date" />
                        </div>
                        <div class="col-span-5">
                            <x-ui.input name="description" icon="edit_note" placeholder="Catatan (opsional)" maxlength="255" x-model="note" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 lg:hidden">
                        @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9', '000', '0'] as $key)
                            <button type="button" x-on:click="press('{{ $key }}')"
                                class="h-12 rounded-tile bg-surface-container-low type-title-lg tabular-nums text-on-surface transition active:bg-surface-container-high">{{ $key }}</button>
                        @endforeach
                        <button type="button" x-on:click="erase()" aria-label="Hapus angka terakhir"
                            class="inline-flex h-12 items-center justify-center rounded-tile bg-surface-container-low text-on-surface transition active:bg-surface-container-high">
                            <x-ui.icon name="backspace" />
                        </button>
                    </div>

                    <x-ui.button type="submit" class="w-full py-5" x-bind:disabled="! canSave">
                        <span x-text="canSave ? (editId ? 'Simpan perubahan' : `Simpan Rp ${formatted}`) : 'Simpan transaksi'"></span>
                    </x-ui.button>
                </form>
                <form x-show="editId !== null" x-cloak method="POST" x-bind:action="action"
                    x-data="{ confirming: false }" x-effect="if (! open) confirming = false"
                    class="px-5" style="padding-bottom: max(1.25rem, env(safe-area-inset-bottom))">
                    @csrf
                    @method('DELETE')
                    <button type="button" x-show="! confirming" x-on:click="confirming = true"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-full border border-error/40 type-label-lg text-error transition hover:bg-error-container/40">
                        <x-ui.icon name="delete" class="text-[20px]" /> Hapus transaksi
                    </button>
                    <div x-show="confirming" x-cloak class="flex items-center gap-2">
                        <p class="flex-1 type-body-md text-on-surface">Yakin ingin menghapus?</p>
                        <x-ui.button variant="outline" size="sm" x-on:click="confirming = false">Batal</x-ui.button>
                        <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-error px-4 type-label-md text-on-error">Ya, hapus</button>
                    </div>
                </form>
            </div>

            {{-- ===== Tampilan 2: pilih kategori ===== --}}
            <div x-show="view === 'categories'" class="flex min-h-0 flex-1 flex-col">
                <div class="flex items-center gap-2 px-3 pb-2 pt-4 lg:pt-5">
                    <button type="button" x-on:click="view = 'form'" aria-label="Kembali"
                        class="inline-flex size-10 items-center justify-center rounded-full text-on-surface hover:bg-surface-container">
                        <x-ui.icon name="arrow_back" />
                    </button>
                    <h2 class="type-title-lg text-on-surface">Pilih kategori</h2>
                </div>

                <div class="overflow-y-auto px-5" style="padding-bottom: max(1.25rem, env(safe-area-inset-bottom))">
                    <x-ui.input name="category_search" icon="search" placeholder="Cari kategori" autocomplete="off" x-model="search" />

                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @foreach ($sheetCategories as $category)
                            <button type="button" x-show="matches(@js($category->name))" x-on:click="pick({{ $category->id }}, @js($category->name))"
                                class="flex flex-col items-center gap-2 rounded-tile border p-3 transition active:scale-95"
                                :class="categoryId === {{ $category->id }} ? 'border-primary bg-secondary-container' : 'border-outline-variant/60 bg-surface-container-low'">
                                <x-ui.category-icon :name="$category->name" :icon="$category->icon" size="lg" />
                                <span class="type-label-md text-on-surface">{{ $category->name }}</span>
                            </button>
                        @endforeach

                        <template x-for="c in extra" :key="c.id">
                            <button type="button" x-show="matches(c.name)" x-on:click="pick(c.id, c.name)"
                                class="flex flex-col items-center gap-2 rounded-tile border p-3 transition active:scale-95"
                                :class="categoryId === c.id ? 'border-primary bg-secondary-container' : 'border-outline-variant/60 bg-surface-container-low'">
                                <span class="inline-flex size-14 items-center justify-center rounded-tile bg-secondary-container text-on-secondary-container">
                                    <span class="material-symbols-outlined" x-text="c.icon"></span>
                                </span>
                                <span class="type-label-md text-on-surface" x-text="c.name"></span>
                            </button>
                        </template>
                    </div>

                    <p x-show="noMatch" class="mt-4 text-center type-body-md text-on-surface-variant">Kategori tidak ditemukan.</p>

                    <div class="mt-5 rounded-tile border border-dashed border-outline-variant bg-surface-container-low p-4">
                        <button type="button" x-show="! creating" x-on:click="creating = true; newName = search"
                            class="flex w-full items-center gap-3 text-start">
                            <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-input bg-primary/10 text-primary">
                                <x-ui.icon name="auto_awesome" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block type-title-md text-on-surface">Perlu kategori sendiri?</span>
                                <span class="block type-label-md text-on-surface-variant">Buat untuk hewan peliharaan, side hustle, atau traveling</span>
                            </span>
                            <x-ui.icon name="add_circle" class="text-primary" />
                        </button>

                        <div x-show="creating" x-cloak class="flex flex-col gap-4">
                            <x-ui.input name="new_category_name" label="Nama kategori" placeholder="Contoh: Hewan peliharaan"
                                maxlength="30" autocomplete="off" x-model="newName" x-on:keydown.enter.prevent="createCategory()" />

                            <div>
                                <p class="mb-2 type-label-lg text-on-surface">Ikon</p>
                                <div class="grid grid-cols-6 gap-2">
                                    <template x-for="i in icons" :key="i">
                                        <button type="button" x-on:click="newIcon = i" :aria-label="i"
                                            class="inline-flex size-10 items-center justify-center rounded-input border transition"
                                            :class="newIcon === i ? 'border-primary bg-secondary-container text-on-secondary-container' : 'border-outline-variant/60 text-on-surface-variant'">
                                            <span class="material-symbols-outlined" x-text="i"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <p x-show="createError" x-text="createError" class="type-label-md text-error"></p>

                            <div class="flex gap-2">
                                <x-ui.button variant="outline" class="flex-1" x-on:click="creating = false; createError = ''">Batal</x-ui.button>
                                <x-ui.button class="flex-1" x-on:click="createCategory()" x-bind:disabled="newName.trim() === '' || saving">Simpan kategori</x-ui.button>
                            </div>
                        </div>
                    </div>

                    <x-ui.button class="mt-5 w-full" x-on:click="view = 'form'" x-bind:disabled="categoryId === null">
                        <span x-text="categoryId !== null ? `Pilih ${categoryName}` : 'Pilih kategori'"></span>
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</div>