<x-layouts::auth :title="__('Masuk')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <h1 class="type-headline-lg text-on-surface">Selamat datang kembali</h1>
            <p class="type-body-md text-on-surface-variant">Lanjutkan mencatat keuanganmu dan pantau pengeluaran bulan ini.</p>
        </div>

        <x-ui.auth-tabs active="login" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input name="email" label="Email" icon="mail" type="email" :value="old('email')"
                required autofocus autocomplete="email" placeholder="nama@email.com" />

            <div class="relative">
                <x-ui.input name="password" label="Password" icon="lock" type="password"
                    required autocomplete="current-password" placeholder="Password" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="absolute end-0 top-0 type-label-md text-primary">
                        Lupa password?
                    </a>
                @endif
            </div>

            <label class="flex items-center gap-2 type-body-md text-on-surface-variant">
                <input type="checkbox" name="remember" class="size-4 rounded accent-primary" @checked(old('remember'))>
                Ingat saya
            </label>

            <x-ui.button type="submit" class="w-full" data-test="login-button">Masuk ke FincKer</x-ui.button>
        </form>
    </div>
</x-layouts::auth>