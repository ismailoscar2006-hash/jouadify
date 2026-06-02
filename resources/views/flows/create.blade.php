<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Create flow') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Register a movement with full traceability.') }}</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl" data-reveal>
        <form method="POST" action="{{ route('flows.store') }}" class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60 sm:p-8">
            @csrf
            @include('flows._form', ['flow' => null, 'zones' => $zones, 'types' => $types, 'submitLabel' => __('Create flow')])
        </form>
    </div>
</x-app-layout>
