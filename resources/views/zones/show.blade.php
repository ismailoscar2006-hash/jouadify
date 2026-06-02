<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $zone->name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Flows linked: :n', ['n' => $zone->flows_count]) }}</p>
            </div>
            @if (auth()->user()->isAdmin())
                <div class="flex gap-2">
                    <a href="{{ route('zones.edit', $zone) }}" class="rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-sm font-semibold dark:border-slate-800 dark:bg-slate-900">{{ __('Edit') }}</a>
                    <form method="POST" action="{{ route('zones.destroy', $zone) }}" onsubmit="return confirm(@js(__('Delete this zone?')))">
                        @csrf
                        @method('DELETE')
                        <x-danger-button type="submit" class="rounded-xl">{{ __('Delete') }}</x-danger-button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
        <a href="{{ route('flows.index', ['zone_id' => $zone->id]) }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">{{ __('View flows in this zone') }} →</a>
    </div>
</x-app-layout>
