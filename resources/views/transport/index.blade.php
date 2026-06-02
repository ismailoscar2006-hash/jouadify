<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Transport planning') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ __('Youssoufia → Safi — estimate wagons and trains for a target tonnage.') }}
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-8" data-reveal>
        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60 sm:p-8">
            <form method="POST" action="{{ route('transport.calculate') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="tonnage" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">{{ __('Tonnage to move') }} (t)</label>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Each wagon carries 60 t; one train has 40 wagons.') }}</p>
                    <input
                        id="tonnage"
                        name="tonnage"
                        type="text"
                        inputmode="decimal"
                        value="{{ old('tonnage', $calculated ? (string) $tonnage : '') }}"
                        placeholder="{{ __('e.g. 1250') }}"
                        class="mt-3 w-full rounded-2xl border border-slate-200/80 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-inner shadow-slate-900/5 outline-none ring-cyan-500/30 placeholder:text-slate-400 focus:border-cyan-500/40 focus:ring-2 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                        required
                    />
                    @error('tonnage')
                        <p class="mt-2 text-sm font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition hover:scale-[1.01] hover:shadow-xl active:scale-[0.99] sm:w-auto"
                >
                    <span class="text-lg" aria-hidden="true">🚆</span>
                    {{ __('Calculate transport') }}
                </button>
            </form>
        </div>

        @if ($calculated && $wagons !== null && $trains !== null)
            <div
                class="grid gap-4 sm:grid-cols-2"
                x-data="{
                    wagonsDisplay: 0,
                    trainsDisplay: 0,
                    init() {
                        const wT = {{ (int) $wagons }};
                        const tT = {{ (int) $trains }};
                        const duration = 950;
                        const start = performance.now();
                        const tick = (now) => {
                            const p = Math.min(1, (now - start) / duration);
                            const ease = 1 - Math.pow(1 - p, 3);
                            this.wagonsDisplay = Math.round(wT * ease);
                            this.trainsDisplay = Math.round(tT * ease);
                            if (p < 1) {
                                requestAnimationFrame(tick);
                            } else {
                                this.wagonsDisplay = wT;
                                this.trainsDisplay = tT;
                            }
                        };
                        requestAnimationFrame(tick);
                    },
                }"
            >
                <div
                    class="group relative translate-y-3 overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50/80 p-6 opacity-0 shadow-md transition-all duration-500 ease-out dark:border-slate-800/80 dark:from-slate-900/80 dark:to-slate-950/80"
                    x-init="requestAnimationFrame(() => { $el.classList.remove('opacity-0', 'translate-y-3'); $el.classList.add('opacity-100'); })"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Wagons needed') }}</div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-4xl font-bold tabular-nums tracking-tight text-slate-900 dark:text-white" x-text="wagonsDisplay">0</span>
                                <span class="text-2xl opacity-80" aria-hidden="true">📦</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('60 tons per wagon (rounded up)') }}</p>
                        </div>
                        <div class="rounded-2xl bg-violet-500/10 p-3 text-3xl ring-1 ring-violet-500/20 dark:bg-violet-500/15">📦</div>
                    </div>
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-violet-500/0 to-cyan-500/0 opacity-0 transition duration-500 group-hover:from-violet-500/5 group-hover:to-cyan-500/5 group-hover:opacity-100"></div>
                </div>

                <div
                    class="group relative translate-y-3 overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50/80 p-6 opacity-0 shadow-md transition-all duration-500 ease-out dark:border-slate-800/80 dark:from-slate-900/80 dark:to-slate-950/80"
                    x-init="setTimeout(() => { $el.classList.remove('opacity-0', 'translate-y-3'); $el.classList.add('opacity-100'); }, 70)"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Trains needed') }}</div>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-4xl font-bold tabular-nums tracking-tight text-slate-900 dark:text-white" x-text="trainsDisplay">0</span>
                                <span class="text-2xl opacity-80" aria-hidden="true">🚆</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('40 wagons per train (rounded up)') }}</p>
                        </div>
                        <div class="rounded-2xl bg-cyan-500/10 p-3 text-3xl ring-1 ring-cyan-500/20 dark:bg-cyan-500/15">🚆</div>
                    </div>
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-cyan-500/0 to-blue-500/0 opacity-0 transition duration-500 group-hover:from-cyan-500/5 group-hover:to-blue-500/5 group-hover:opacity-100"></div>
                </div>
            </div>

            <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                {{ __('For') }}
                <span class="font-semibold text-slate-800 dark:text-slate-200">{{ number_format((float) $tonnage, 2, '.', ' ') }}</span>
                t — {{ __('capacity is computed with full wagon / train loads.') }}
            </p>
        @endif
    </div>
</x-app-layout>
