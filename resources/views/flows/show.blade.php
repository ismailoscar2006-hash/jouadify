<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Flow details') }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">#{{ $flow->id }} · {{ $flow->date->format('M d, Y') }}</p>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('flows.edit', $flow) }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:scale-[1.02] hover:shadow-md active:scale-[0.98] dark:bg-white dark:text-slate-900">
                        {{ __('Edit') }}
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6" data-reveal>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Source') }}</div>
                <div class="mt-2 text-lg font-semibold text-slate-900 dark:text-white">{{ $flow->source }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Destination') }}</div>
                <div class="mt-2 text-lg font-semibold text-slate-900 dark:text-white">{{ $flow->destination }}</div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Quantity') }}</div>
                <div class="mt-2 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ number_format((float) $flow->quantity, 2) }} t</div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Material') }}</div>
                <div class="mt-3">
                    <x-flow-material-badge :material="$flow->material" :raw="$flow->getRawOriginal('material')" />
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Type') }}</div>
                @php
                    $badge = match ($flow->type) {
                        \App\Enums\FlowType::Entry => 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20 dark:text-emerald-300',
                        \App\Enums\FlowType::Exit => 'bg-orange-500/10 text-orange-700 ring-orange-500/20 dark:text-orange-300',
                        default => 'bg-sky-500/10 text-sky-700 ring-sky-500/20 dark:text-sky-300',
                    };
                @endphp
                <div class="mt-3 inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $badge }}">
                    {{ $flow->type->label() }}
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Zone') }}</div>
                <div class="mt-2 text-lg font-semibold text-slate-900 dark:text-white">{{ $flow->zone->name }}</div>
            </div>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('flows.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
                ← {{ __('Back to flows') }}
            </a>
        </div>
    </div>
</x-app-layout>
