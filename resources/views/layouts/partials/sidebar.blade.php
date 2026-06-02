@php
    $nav = [
        ['route' => 'dashboard', 'label' => __('Dashboard'), 'icon' => 'home', 'match' => ['dashboard', 'dashboard.charts']],
        ['route' => 'flows.index', 'label' => __('Flows'), 'icon' => 'truck', 'match' => ['flows.*']],
        ['route' => 'stock.index', 'label' => __('Stock'), 'icon' => 'cube', 'match' => ['stock.*']],
        ['route' => 'transport.index', 'label' => __('Transport'), 'icon' => 'train', 'match' => ['transport.*']],
        ['route' => 'zones.index', 'label' => __('Zones'), 'icon' => 'map', 'match' => ['zones.*']],
        ['route' => 'analytics.index', 'label' => __('Analytics'), 'icon' => 'chart', 'match' => ['analytics.*']],
        ['route' => 'settings.index', 'label' => __('Settings'), 'icon' => 'settings', 'match' => ['settings.*']],
    ];
@endphp

<div
    class="fixed inset-y-0 left-0 z-40 flex -translate-x-full transform flex-col border-r border-slate-200/70 bg-white/90 backdrop-blur-2xl transition-all duration-300 ease-out dark:border-slate-800/80 dark:bg-slate-950/90 lg:translate-x-0"
    :class="[
        sidebarOpen ? 'translate-x-0' : '',
        $store.sidebar.collapsed ? 'w-20 lg:w-20' : 'w-72',
    ]"
>
    <div class="flex h-16 shrink-0 items-center gap-2 border-b border-slate-200/70 px-3 dark:border-slate-800/80" :class="$store.sidebar.collapsed ? 'justify-center px-2' : 'gap-3 px-4'">
        <x-safi-logo class="h-9 w-9 shrink-0" />
        <div class="min-w-0 overflow-hidden transition-opacity" :class="$store.sidebar.collapsed ? 'hidden lg:hidden' : ''">
            <div class="truncate text-sm font-bold tracking-tight text-slate-900 dark:text-white">{{ config('app.name') }}</div>
            <div class="truncate text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ __('SAFI Control') }}</div>
        </div>
    </div>

    <button
        type="button"
        class="mx-2 mt-2 hidden rounded-xl border border-slate-200/80 bg-white py-2 text-xs font-semibold text-slate-600 shadow-sm hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 lg:block"
        :class="$store.sidebar.collapsed ? 'px-2' : 'px-3'"
        @click="$store.sidebar.toggle()"
    >
        <span x-show="!$store.sidebar.collapsed" x-cloak>{{ __('Collapse') }}</span>
        <span x-show="$store.sidebar.collapsed" x-cloak>»</span>
    </button>

    <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-3">
        @foreach ($nav as $item)
            @php($active = request()->routeIs(...$item['match']))
            <a
                href="{{ route($item['route']) }}"
                @click="sidebarOpen = false"
                class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-medium transition-all duration-200
                    {{ $active
                        ? 'bg-gradient-to-r from-cyan-500 to-blue-700 text-white shadow-lg shadow-cyan-500/25'
                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white' }}"
                :class="$store.sidebar.collapsed ? 'justify-center px-0' : ''"
                :title="$store.sidebar.collapsed ? @js($item['label']) : ''"
            >
                @include('layouts.partials.icons.'.$item['icon'])
                <span class="truncate transition-opacity" :class="$store.sidebar.collapsed ? 'lg:hidden' : ''">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 space-y-2 border-t border-slate-200/70 p-3 dark:border-slate-800/80">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200/80 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:scale-[1.01] hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                :class="$store.sidebar.collapsed ? 'px-0' : ''"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M15 12H4m11 0-3-3m3 3-3 3M8 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-2"/></svg>
                <span :class="$store.sidebar.collapsed ? 'lg:hidden' : ''">{{ __('Logout') }}</span>
            </button>
        </form>
    </div>
</div>

<div
    class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-sm transition-opacity lg:hidden"
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    style="display: none;"
></div>
