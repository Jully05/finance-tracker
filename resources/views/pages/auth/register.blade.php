<x-layouts::auth :title="__('Daftar')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <h1 class="type-headline-lg text-on-surface">Buat akun FincKer</h1>
            <p class="type-body-md text-on-surface-variant">Catat setiap pengeluaran dalam hitungan detik dan lihat ke mana uangmu pergi.</p>
        </div>

        <x-ui.auth-tabs active="register" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf

            <x-ui.input name="name" label="Nama lengkap" icon="person" :value="old('name')"
                required autofocus autocomplete="name" placeholder="Nama lengkap" />

            <x-ui.input name="email" label="Email" icon="mail" type="email" :value="old('email')"
                required autocomplete="email" placeholder="nama@email.com" />

            <x-ui.input name="password" label="Password" icon="lock" type="password"
                required autocomplete="new-password" placeholder="Password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}" />

            <x-ui.input name="password_confirmation" label="Konfirmasi password" icon="lock" type="password"
                required autocomplete="new-password" placeholder="Ulangi password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}" />

            <x-ui.button type="submit" class="w-full" data-test="register-user-button">Buat akun</x-ui.button>
        </form>
    </div>
</x-layouts::auth>