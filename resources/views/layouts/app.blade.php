@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="min-h-screen bg-background font-sans text-on-surface antialiased">
        <div class="lg:flex">
            <x-ui.sidebar />

            <main class="min-w-0 flex-1 px-5 pb-32 pt-6 lg:px-10 lg:pb-10 lg:pt-10">
                <div class="mx-auto w-full max-w-md lg:max-w-5xl">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <x-ui.bottom-nav />

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        <x-ui.transaction-sheet />
        <x-ui.toast />
        @fluxScripts
    </body>
</html>