<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
        <main class="mx-auto w-full max-w-6xl p-6 lg:p-10">
            {{ $slot }}
        </main>

        @fluxScripts
    </body>
</html>

