<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Activity log') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Immutable audit trail for sensitive operations.') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6" data-reveal>
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/80 text-sm dark:divide-slate-800/80">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950/40 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">{{ __('When') }}</th>
                            <th class="px-4 py-3">{{ __('User') }}</th>
                            <th class="px-4 py-3">{{ __('Action') }}</th>
                            <th class="px-4 py-3">{{ __('Description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800/70">
                        @foreach ($logs as $log)
                            <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700 dark:text-slate-200">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 text-slate-800 dark:text-slate-100">{{ $log->user?->name ?? __('System') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-slate-900/5 px-2.5 py-1 text-xs font-semibold text-slate-800 ring-1 ring-inset ring-slate-900/10 dark:bg-white/5 dark:text-slate-100 dark:ring-white/10">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700 dark:text-slate-200">{{ $log->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
