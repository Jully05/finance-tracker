@props(['active' => 'login'])
<div class="grid grid-cols-2 gap-1 rounded-full bg-surface-container p-1">
    <a href="{{ route('login') }}" wire:navigate
        class="rounded-full py-2.5 text-center type-label-lg transition {{ $active === 'login' ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant' }}">Masuk</a>
    <a href="{{ route('register') }}" wire:navigate
        class="rounded-full py-2.5 text-center type-label-lg transition {{ $active === 'register' ? 'bg-card text-primary shadow-soft' : 'text-on-surface-variant' }}">Daftar</a>
</div>