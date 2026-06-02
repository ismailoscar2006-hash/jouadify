<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Stock by zone') }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Automatic stock: entries minus exits. Transfers are neutral.') }}</p>
            </div>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:scale-[1.02] hover:shadow-md active:scale-[0.98] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100"
                x-data="stockZoneRefresh"
                data-stock-url="{{ url(route('stock.data')) }}"
                data-stock-locale="{{ str_replace('_', '-', app()->getLocale()) }}"
                data-label-low="{{ __('Low') }}"
                data-label-over="{{ __('Overstock') }}"
                data-label-healthy="{{ __('Healthy') }}"
                x-on:click="refresh()"
                x-bind:disabled="loading"
            >
                <span x-show="!loading">{{ __('Refresh') }}</span>
                <span x-show="loading" x-cloak>{{ __('Updating…') }}</span>
            </button>
        </div>
    </x-slot>

    <div class="space-y-6" data-reveal>
        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Global stock') }}</div>
            <div id="stock-total" class="mt-2 text-4xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ number_format($total, 2) }}</div>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ __('Low stock / overstock thresholds are configurable in config/logistics.php') }}</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($rows as $row)
                @php
                    /** @var \App\Models\Zone $zone */
                    $zone = $row['zone'];
                    $badgeOk = 'bg-slate-100 text-slate-700 ring-slate-500/10 dark:bg-slate-800 dark:text-slate-200';
                    $badgeLow = 'bg-rose-500/10 text-rose-700 ring-rose-500/20 dark:text-rose-300';
                    $badgeOver = 'bg-amber-500/10 text-amber-800 ring-amber-500/20 dark:text-amber-200';
                    $badgeClass = match ($row['status']) {
                        'low' => $badgeLow,
                        'over' => $badgeOver,
                        default => $badgeOk,
                    };
                    $label = match ($row['status']) {
                        'low' => __('Low'),
                        'over' => __('Overstock'),
                        default => __('Healthy'),
                    };
                @endphp

                <div
                    data-zone-row="{{ $zone->id }}"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800/80 dark:bg-slate-900/60"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $zone->name }}</div>
                            <div class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">
                                <span data-stock>{{ number_format($row['stock'], 2) }}</span> t
                            </div>
                        </div>
                        <span data-badge class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $badgeClass }}">
                            {{ $label }}
                        </span>
                    </div>
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-indigo-500/0 via-transparent to-fuchsia-500/0 opacity-0 transition group-hover:from-indigo-500/5 group-hover:to-fuchsia-500/5 group-hover:opacity-100"></div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
