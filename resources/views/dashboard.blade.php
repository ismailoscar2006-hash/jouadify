<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Command center') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Live logistics intelligence, stock posture, and tonnage throughput.') }}</p>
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
        data-charts-url="{{ route('dashboard.charts') }}"
        data-flows="{{ $flowsCount }}"
        data-stock="{{ $currentStock }}"
        data-tonnage="{{ $totalTonnageThroughput }}"
        data-reveal
        data-chart-i18n="{{ e(json_encode($chartI18n, JSON_UNESCAPED_UNICODE)) }}"
    >
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-indigo-500/10 via-transparent to-fuchsia-500/10 opacity-0 transition group-hover:opacity-100"></div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total flows') }}</div>
                <div id="kpiFlows" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">0</div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('Recorded movements across your network') }}</p>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-transparent to-cyan-500/10 opacity-0 transition group-hover:opacity-100"></div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Current stock') }}</div>
                <div id="kpiStock" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">0</div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('Entries minus exits (transfers excluded)') }}</p>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800/80 dark:bg-slate-900/60 sm:col-span-2 xl:col-span-1">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-orange-500/10 via-transparent to-rose-500/10 opacity-0 transition group-hover:opacity-100"></div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Monthly throughput') }}</div>
                <div id="kpiTonnage" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">0</div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('Sum of incoming, outgoing, and transfers (MTD)') }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Throughput by material (this month)') }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Total tonnage and flow count per catalog material.') }}</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($materialStatsMonth['rows'] as $row)
                    <div class="rounded-xl border border-slate-200/70 bg-slate-50/50 p-4 dark:border-slate-800/80 dark:bg-slate-950/40">
                        <x-flow-material-badge :material="$row['material']" />
                        <div class="mt-3 text-2xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-white">{{ number_format($row['tonnage'], 2) }} <span class="text-sm font-medium text-slate-500 dark:text-slate-400">t</span></div>
                        <div class="mt-1 text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Flows') }}: {{ $row['count'] }}</div>
                    </div>
                @endforeach
            </div>
            @if ($materialStatsMonth['unassigned_count'] > 0)
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                    {{ __('Legacy flows without material') }}:
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $materialStatsMonth['unassigned_count'] }}</span>
                    ({{ number_format($materialStatsMonth['unassigned_tonnage'], 2) }} t)
                </p>
            @endif
        </div>

        @if ($stockAlerts['low']->isNotEmpty() || $stockAlerts['over']->isNotEmpty())
            <div class="grid gap-4 md:grid-cols-2" data-reveal>
                @if ($stockAlerts['low']->isNotEmpty())
                    <div class="rounded-2xl border border-rose-500/30 bg-rose-500/5 p-4 dark:bg-rose-950/30">
                        <div class="text-xs font-bold uppercase tracking-wide text-rose-700 dark:text-rose-300">{{ __('Low stock') }}</div>
                        <ul class="mt-2 space-y-1 text-sm text-rose-900 dark:text-rose-100">
                            @foreach ($stockAlerts['low'] as $a)
                                <li>{{ $a['zone']->name }}: <strong>{{ number_format($a['stock'], 2) }} t</strong></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($stockAlerts['over']->isNotEmpty())
                    <div class="rounded-2xl border border-amber-500/30 bg-amber-500/5 p-4 dark:bg-amber-950/20">
                        <div class="text-xs font-bold uppercase tracking-wide text-amber-800 dark:text-amber-200">{{ __('Overstock') }}</div>
                        <ul class="mt-2 space-y-1 text-sm text-amber-950 dark:text-amber-50">
                            @foreach ($stockAlerts['over'] as $a)
                                <li>{{ $a['zone']->name }}: <strong>{{ number_format($a['stock'], 2) }} t</strong></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-2" data-reveal>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Recent activity') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Latest audited operations') }}</p>
                <ul class="mt-4 divide-y divide-slate-200/70 dark:divide-slate-800/70">
                    @forelse ($recentActivities as $log)
                        <li class="flex flex-wrap items-baseline justify-between gap-2 py-3 text-sm">
                            <span class="font-medium text-slate-800 dark:text-slate-100">{{ $log->description ?? $log->action }}</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-slate-500">{{ __('No activity yet.') }}</li>
                    @endforelse
                </ul>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Weekly throughput') }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Total movement volume by week') }}</p>
                <div class="relative mt-6 h-64">
                    <div data-skeleton class="absolute inset-0 animate-pulse rounded-xl bg-slate-100/80 dark:bg-slate-800/60"></div>
                    <canvas data-chart-bar-weeks class="relative h-full w-full opacity-0 transition-opacity"></canvas>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2" data-reveal>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Stock evolution') }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Cumulative tonnage balance over the last 30 days') }}</p>
                    </div>
                </div>
                <div class="relative mt-6 h-72">
                    <div data-skeleton class="absolute inset-0 animate-pulse rounded-xl bg-slate-100/80 dark:bg-slate-800/60"></div>
                    <canvas data-chart-line class="relative h-full w-full opacity-0 transition-opacity"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Tonnage by day') }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Stacked movement intensity (14 days)') }}</p>
                    </div>
                </div>
                <div class="relative mt-6 h-72">
                    <div data-skeleton class="absolute inset-0 animate-pulse rounded-xl bg-slate-100/80 dark:bg-slate-800/60"></div>
                    <canvas data-chart-bar class="relative h-full w-full opacity-0 transition-opacity"></canvas>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3" data-reveal>
            @foreach ([
                ['title' => __('Today'), 'prefix' => 'Day'],
                ['title' => __('This week'), 'prefix' => 'Week'],
                ['title' => __('This month'), 'prefix' => 'Month'],
            ] as $block)
                @php
                    $t = match ($block['prefix']) {
                        'Day' => $tonnageDay,
                        'Week' => $tonnageWeek,
                        default => $tonnageMonth,
                    };
                @endphp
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
    </div>
</x-app-layout>
