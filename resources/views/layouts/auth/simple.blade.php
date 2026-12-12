@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="min-h-svh bg-background font-sans text-on-surface antialiased lg:bg-surface-container-low">
        <div class="mx-auto flex min-h-svh w-full max-w-md flex-col px-5 py-6 lg:justify-center lg:px-0">
            <div class="lg:rounded-card lg:border lg:border-outline-variant/40 lg:bg-card lg:p-8 lg:shadow-soft">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2">
                    <span class="inline-flex size-10 items-center justify-center rounded-input bg-primary text-on-primary">
                        <x-ui.icon name="account_balance_wallet" />
                    </span>
                    <span class="type-headline-md text-on-surface">FincKer</span>
                </a>

                <div class="mt-8">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>