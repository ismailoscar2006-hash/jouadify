<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Zones') }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Operational areas for stock and flows.') }}</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('zones.create') }}" class="inline-flex justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition hover:scale-[1.02]">{{ __('New zone') }}</a>
            @endif
        </div>
    </x-slot>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
        <table class="min-w-full divide-y divide-slate-200/80 text-sm dark:divide-slate-800/80">
            <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950/40 dark:text-slate-400">
                <tr>
                    <th class="px-4 py-3">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Flows') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800/70">
                @foreach ($zones as $zone)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ $zone->name }}</td>
                        <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-300">{{ $zone->flows_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('zones.show', $zone) }}" class="font-semibold text-indigo-600 dark:text-indigo-300">{{ __('View') }}</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('zones.edit', $zone) }}" class="ms-2 font-semibold text-slate-700 dark:text-slate-200">{{ __('Edit') }}</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t border-slate-200/70 px-4 py-3 dark:border-slate-800/70">{{ $zones->links() }}</div>
    </div>
</x-app-layout>
