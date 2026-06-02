<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
    <body class="h-full bg-gradient-to-br from-slate-50 via-cyan-50/30 to-slate-100 text-slate-900 antialiased dark:from-safi-primary dark:via-safi-secondary dark:to-slate-950 dark:text-slate-100">
        <div class="min-h-full" x-data="{ sidebarOpen: false }">
            @include('layouts.partials.sidebar')

            <div class="transition-[padding] duration-300 ease-out" :class="$store.sidebar.collapsed ? 'lg:pl-24' : 'lg:pl-72'">
                @include('layouts.partials.topbar')

                @isset($header)
                    <div class="border-b border-slate-200/70 bg-white/70 px-4 py-5 backdrop-blur-xl dark:border-slate-800/80 dark:bg-slate-950/40 sm:px-8">
                        {{ $header }}
                    </div>
                @endisset

                <main class="px-4 py-8 sm:px-8" data-page-shell>
                    {{ $slot }}
                </main>
            </div>
        </div>

        <div
            x-data="{ show: @json(session()->has('toast')) }"
            x-init="if (show) { setTimeout(() => show = false, 4200) }"
            class="pointer-events-none fixed inset-x-0 bottom-6 z-50 flex justify-center px-4"
        >
            <div
                x-show="show"
                x-transition
                class="pointer-events-auto max-w-lg rounded-2xl border border-slate-200/80 bg-white/90 px-5 py-4 text-sm font-medium text-slate-800 shadow-xl shadow-slate-900/10 backdrop-blur-xl dark:border-slate-700/80 dark:bg-slate-900/90 dark:text-slate-100"
                style="display: none;"
            >
                {{ session('toast') }}
            </div>
        </div>

        <div
            id="safi-toast"
            class="pointer-events-none fixed inset-x-0 bottom-6 z-[60] hidden px-4 text-center"
            aria-live="polite"
        >
            <span class="pointer-events-auto inline-block rounded-2xl border border-cyan-500/30 bg-slate-900/95 px-5 py-3 text-sm font-medium text-cyan-50 shadow-2xl shadow-cyan-500/20 backdrop-blur-xl"></span>
        </div>

        @stack('scripts')
    </body>
</html>
