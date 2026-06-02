<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Analytics') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Deep tonnage view, trends, and recent flow activity.') }}</p>
        </div>
    </x-slot>

    @php
        $chartI18n = [
            'cumulativeStock' => __('Cumulative stock (t)'),
            'incoming' => __('Incoming'),
            'outgoing' => __('Outgoing'),
            'transfer' => __('Transfer'),
            'throughputWeek' => __('Throughput (t)'),
        ];
    @endphp
    <div
        class="space-y-8"
        data-dashboard-charts
        data-mode="charts-only"
        data-charts-url="{{ route('dashboard.charts') }}"
        data-reveal
        data-chart-i18n="{{ e(json_encode($chartI18n, JSON_UNESCAPED_UNICODE)) }}"
    >
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total flows') }}</div>
                <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ number_format($flowsCount) }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Current stock') }}</div>
                <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ number_format($currentStock, 2) }} t</div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('MTD throughput') }}</div>
                <div class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ number_format($tonnageMonth['total_throughput'], 2) }} t</div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2" data-reveal>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Stock evolution') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Cumulative balance (30 days)') }}</p>
                <div class="relative mt-6 h-72">
                    <div data-skeleton class="absolute inset-0 animate-pulse rounded-xl bg-slate-100/80 dark:bg-slate-800/60"></div>
                    <canvas data-chart-line class="relative h-full w-full opacity-0 transition-opacity"></canvas>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Tonnage by day') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Stacked movement (14 days)') }}</p>
                <div class="relative mt-6 h-72">
                    <div data-skeleton class="absolute inset-0 animate-pulse rounded-xl bg-slate-100/80 dark:bg-slate-800/60"></div>
                    <canvas data-chart-bar class="relative h-full w-full opacity-0 transition-opacity"></canvas>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3" data-reveal>
            @foreach ([
                ['title' => __('Today'), 'prefix' => 'Day', 't' => $tonnageDay],
                ['title' => __('This week'), 'prefix' => 'Week', 't' => $tonnageWeek],
                ['title' => __('This month'), 'prefix' => 'Month', 't' => $tonnageMonth],
            ] as $block)
                @php($t = $block['t'])
                <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $block['title'] }}</div>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Incoming') }}</dt>
                            <dd id="kpiIncoming{{ $block['prefix'] }}" class="font-semibold text-emerald-600 dark:text-emerald-400">{{ number_format($t['incoming'], 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Outgoing') }}</dt>
                            <dd id="kpiOutgoing{{ $block['prefix'] }}" class="font-semibold text-orange-600 dark:text-orange-400">{{ number_format($t['outgoing'], 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-slate-200/70 pt-3 dark:border-slate-800/80">
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Total throughput') }}</dt>
                            <dd id="kpiTotal{{ $block['prefix'] }}" class="font-semibold text-slate-900 dark:text-white">{{ number_format($t['total_throughput'], 2) }}</dd>
                        </div>
                    </dl>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Recent flows') }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Latest movements across zones') }}</p>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="py-2 pe-4">{{ __('Date') }}</th>
                            <th class="py-2 pe-4">{{ __('Type') }}</th>
                            <th class="py-2 pe-4">{{ __('Route') }}</th>
                            <th class="py-2 pe-4">{{ __('Material') }}</th>
                            <th class="py-2 pe-4 text-right">{{ __('Qty') }}</th>
                            <th class="py-2">{{ __('Zone') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800/70">
                        @foreach ($recentFlows as $flow)
                            <tr class="text-slate-800 dark:text-slate-100">
                                <td class="py-2 pe-4 whitespace-nowrap">{{ $flow->date->format('Y-m-d') }}</td>
                                <td class="py-2 pe-4">{{ $flow->type->label() }}</td>
                                <td class="py-2 pe-4">{{ \Illuminate\Support\Str::limit($flow->source.' → '.$flow->destination, 42) }}</td>
                                <td class="py-2 pe-4"><x-flow-material-badge :material="$flow->material" :raw="$flow->getRawOriginal('material')" /></td>
                                <td class="py-2 pe-4 text-right font-medium">{{ number_format((float) $flow->quantity, 2) }}</td>
                                <td class="py-2">{{ $flow->zone->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
