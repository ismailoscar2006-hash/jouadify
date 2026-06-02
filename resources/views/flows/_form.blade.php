@props(['flow' => null, 'zones', 'types', 'submitLabel'])

<div class="grid gap-6 lg:grid-cols-2">
    <div class="lg:col-span-2 grid gap-6 sm:grid-cols-2">
        <div>
            <x-input-label for="source" :value="__('Source')" />
            <x-text-input id="source" class="mt-1 block w-full" type="text" name="source" :value="old('source', $flow?->source)" required minlength="2" />
            <x-input-error :messages="$errors->get('source')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="destination" :value="__('Destination')" />
            <x-text-input id="destination" class="mt-1 block w-full" type="text" name="destination" :value="old('destination', $flow?->destination)" required minlength="2" />
            <x-input-error :messages="$errors->get('destination')" class="mt-2" />
        </div>
    </div>

    <div class="lg:col-span-2">
        <x-input-label for="material" :value="__('Material')" />
        <select id="material" name="material" required class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
            @foreach (\App\Enums\FlowMaterial::cases() as $mat)
                <option value="{{ $mat->value }}" @selected(old('material', $flow?->material?->value) === $mat->value)>
                    {{ $mat->label() }}
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Youssoufia → Safi: Phosphate, Soufre. Safi → Youssoufia: Engrais, Acide phosphorique.') }}</p>
        <x-input-error :messages="$errors->get('material')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="quantity" :value="__('Quantity (t)')" />
        <x-text-input id="quantity" class="mt-1 block w-full" type="number" step="0.01" min="0.01" name="quantity" :value="old('quantity', $flow?->quantity)" required />
        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="date" :value="__('Date')" />
        <x-text-input id="date" class="mt-1 block w-full" type="date" name="date" :value="old('date', $flow?->date?->format('Y-m-d') ?? now()->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="type" :value="__('Type')" />
        <select id="type" name="type" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(old('type', $flow?->type?->value) === $type->value)>
                    {{ $type->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="zone_id" :value="__('Zone')" />
        <select id="zone_id" name="zone_id" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
            @foreach ($zones as $zone)
                <option value="{{ $zone->id }}" @selected((string) old('zone_id', $flow?->zone_id) === (string) $zone->id)>
                    {{ $zone->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('zone_id')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end gap-3 lg:col-span-2">
        <a href="{{ route('flows.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">
            {{ __('Cancel') }}
        </a>
        <x-primary-button class="rounded-xl px-5 transition hover:scale-[1.02] active:scale-[0.98]">
            {{ $submitLabel }}
        </x-primary-button>
    </div>
</div>
