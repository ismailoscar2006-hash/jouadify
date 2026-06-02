<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Settings') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Workspace preferences and shortcuts.') }}</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6" data-reveal>
        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Account') }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Manage password and profile details.') }}</p>
            <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex rounded-xl bg-gradient-to-r from-cyan-500 to-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition hover:scale-[1.02]">{{ __('Open profile') }}</a>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Logistics thresholds') }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ __('Low stock and overstock limits are configured in') }} <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs dark:bg-slate-800">config/logistics.php</code>.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Appearance') }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Use the sun/moon control in the top bar to switch light and dark themes.') }}</p>
        </div>
    </div>
</x-app-layout>
