<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Edit zone') }}</h1>
    </x-slot>

    <form method="POST" action="{{ route('zones.update', $zone) }}" class="mx-auto max-w-lg rounded-2xl border border-slate-200/80 bg-white/80 p-6 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
        @csrf
        @method('PUT')
        <div>
            <x-input-label for="name" :value="__('Zone name')" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name', $zone->name)" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <a href="{{ route('zones.index') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300">{{ __('Cancel') }}</a>
            <x-primary-button class="rounded-xl">{{ __('Save') }}</x-primary-button>
        </div>
    </form>
</x-app-layout>
