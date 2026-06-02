<div class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/70 backdrop-blur-xl dark:border-slate-800/80 dark:bg-slate-950/40">
    <div class="flex h-16 flex-wrap items-center justify-between gap-3 px-4 sm:px-8">
        <div class="flex min-w-0 flex-1 items-center gap-3">
            <button
                type="button"
                class="inline-flex shrink-0 items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-2 text-slate-700 shadow-sm transition hover:scale-[1.02] hover:shadow-md active:scale-[0.98] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 lg:hidden"
                @click="sidebarOpen = true"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.7" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>

            <nav class="hidden shrink-0 items-center gap-1 md:flex" aria-label="{{ __('Main navigation') }}">
                <a href="{{ route('dashboard') }}" class="rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white {{ request()->routeIs('dashboard', 'dashboard.charts') ? 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white' : '' }}">{{ __('Dashboard') }}</a>
                <a href="{{ route('transport.index') }}" class="rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white {{ request()->routeIs('transport.*') ? 'bg-cyan-500/15 text-cyan-800 dark:text-cyan-200' : '' }}">{{ __('Transport') }}</a>
                <a href="{{ route('stock.index') }}" class="rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white {{ request()->routeIs('stock.*') ? 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white' : '' }}">{{ __('Stock') }}</a>
            </nav>

            <form action="{{ route('search') }}" method="GET" class="hidden min-w-0 max-w-md flex-1 sm:block">
                <label class="sr-only" for="global-search">{{ __('Search flows') }}</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 start-3 flex items-center text-slate-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.7" stroke-linecap="round" d="M21 21l-4.3-4.3M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                    </span>
                    <input
                        id="global-search"
                        name="q"
                        type="search"
                        value="{{ request('q') }}"
                        placeholder="{{ __('Search source, destination…') }}"
                        class="w-full rounded-2xl border border-slate-200/80 bg-white py-2.5 ps-10 pe-4 text-sm text-slate-800 shadow-inner shadow-slate-900/5 outline-none ring-cyan-500/30 placeholder:text-slate-400 focus:border-cyan-500/40 focus:ring-2 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100"
                    />
                </div>
            </form>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <div class="relative" x-data="{ open: false }">
                <button
                    type="button"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200/80 bg-white text-slate-700 shadow-sm transition hover:scale-[1.05] hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200"
                    @click="open = !open"
                    aria-label="{{ __('Notifications') }}"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M14 8a4 4 0 1 0-8 0c0 7-4 7-4 7h16s-4 0-4-7M11 20a2 2 0 0 0 4 0"/></svg>
                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-gradient-to-br from-cyan-400 to-sky-500 ring-2 ring-white dark:ring-slate-900"></span>
                </button>
                <div
                    x-show="open"
                    x-transition
                    @click.outside="open = false"
                    class="absolute end-0 z-50 mt-2 w-80 origin-top-right rounded-2xl border border-slate-200/80 bg-white/95 p-4 text-sm shadow-2xl dark:border-slate-800 dark:bg-slate-900/95"
                    style="display: none;"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-900 dark:text-white">{{ __('Notifications') }}</span>
                        <span class="rounded-full bg-sky-500/10 px-2 py-0.5 text-xs font-semibold text-sky-700 dark:text-sky-300">2</span>
                    </div>
                    <ul class="mt-3 space-y-2">
                        <li class="rounded-xl bg-slate-50/80 px-3 py-2 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                            <span class="font-medium text-slate-900 dark:text-white">{{ __('Stock alert') }}</span>
                            <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">{{ __('Review low / overstock in Stock & dashboard alerts.') }}</span>
                        </li>
                        <li class="rounded-xl bg-slate-50/80 px-3 py-2 text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                            <span class="font-medium text-slate-900 dark:text-white">{{ __('Throughput insight') }}</span>
                            <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">{{ __('Weekly bars updated in Analytics.') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:scale-[1.02] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200"
                @click="$store.theme.toggle()"
            >
                <span x-show="$store.theme.on" x-cloak class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.7" stroke-linecap="round" d="M12 3v1M12 20v1M4.22 4.22l.7.7M18.36 5.64l.7-.7M3 12h1M20 12h1M4.22 19.78l.7-.7M18.36 18.36l.7.7"/><circle cx="12" cy="12" r="4" stroke-width="1.7"/></svg>
                    {{ __('Light') }}
                </span>
                <span x-show="!$store.theme.on" x-cloak class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.7" stroke-linecap="round" d="M21 14.5A8.5 8.5 0 0 1 9.5 3a8.5 8.5 0 1 0 11.5 11.5Z"/></svg>
                    {{ __('Dark') }}
                </span>
            </button>

            <x-dropdown align="right" width="56">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-white px-3 py-2 text-left text-sm font-semibold text-slate-800 shadow-sm transition hover:scale-[1.02] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-xs font-bold text-white">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="hidden sm:block">
                            <span class="block leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                                {{ auth()->user()->isAdmin() ? __('Administrator') : __('Viewer') }}
                            </span>
                        </span>
                        <svg class="hidden h-4 w-4 text-slate-400 sm:block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.94a.75.75 0 111.08 1.04l-4.24 4.5a.75.75 0 01-1.08 0l-4.24-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    @if (auth()->user()->isAdmin())
                        <x-dropdown-link :href="route('activity.index')">{{ __('Audit log') }}</x-dropdown-link>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</div>
