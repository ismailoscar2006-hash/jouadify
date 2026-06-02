<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            (function () {
                const t = localStorage.getItem('theme');
                const dark = t !== 'light';
                document.documentElement.classList.toggle('dark', dark);
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="relative min-h-full overflow-x-hidden bg-slate-950 text-slate-100 antialiased">
        <div class="pointer-events-none fixed inset-0" aria-hidden="true">
            <div class="auth-aurora absolute -left-1/3 top-0 h-[100%] w-[85%] rounded-full bg-gradient-to-br from-blue-700/35 via-indigo-800/25 to-cyan-500/20 blur-3xl"></div>
            <div class="auth-aurora absolute -right-1/4 bottom-0 h-[85%] w-[70%] rounded-full bg-gradient-to-tl from-cyan-500/25 via-blue-900/30 to-violet-900/25 blur-3xl" style="animation-delay: -6s;"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(56,189,248,0.07),_transparent_50%)]"></div>
        </div>

        <div class="relative z-10 flex min-h-full flex-col px-4 py-10 sm:px-6" x-data>
            <div class="mx-auto mb-8 flex w-full max-w-md flex-col items-center text-center">
                <a href="{{ url('/') }}" class="group inline-flex flex-col items-center gap-3 transition hover:opacity-90">
                    <x-safi-logo class="h-16 w-16 drop-shadow-[0_0_28px_rgba(34,211,238,0.35)] transition duration-300 group-hover:scale-105" />
                    <span class="text-sm font-semibold tracking-tight text-white">{{ config('app.name') }}</span>
                </a>
            </div>

            <div class="mx-auto w-full max-w-md">
                <div
                    class="rounded-[2rem] border border-white/10 bg-white/[0.06] p-8 shadow-2xl shadow-cyan-500/5 ring-1 ring-white/10 backdrop-blur-2xl transition duration-300 hover:shadow-cyan-500/10 sm:p-10"
                    data-reveal
                >
                    {{ $slot }}
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-4 text-xs text-slate-400">
                    <a href="{{ url('/') }}" class="font-medium text-cyan-200/90 underline-offset-4 transition hover:text-white hover:underline">{{ __('Home') }}</a>
                    <span class="text-slate-600">·</span>
                    <button
                        type="button"
                        class="font-medium text-cyan-200/90 underline-offset-4 transition hover:text-white hover:underline"
                        @click="$store.theme.toggle()"
                    >
                        {{ __('Toggle theme') }}
                    </button>
                </div>
            </div>
        </div>
    </body>
</html>
