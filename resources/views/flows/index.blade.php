@php
    $flowCfg = [
        'store' => route('flows.store'),
        'csrf' => csrf_token(),
        'flowsBase' => url('/flows'),
        'zones' => $zones->map(fn ($z) => ['id' => $z->id, 'name' => $z->name])->values()->all(),
        'types' => collect(\App\Enums\FlowType::cases())->map(fn ($t) => ['value' => $t->value, 'label' => $t->label()])->values()->all(),
        'materials' => collect(\App\Enums\FlowMaterial::cases())->map(fn ($m) => ['value' => $m->value, 'label' => $m->label()])->values()->all(),
        'defaultMaterial' => \App\Enums\FlowMaterial::Phosphate->value,
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Logistics flows') }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Search, filter, and manage movements—quick modals for admins.') }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('flows.export', request()->query()) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:scale-[1.02] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                        {{ __('Export CSV') }}
                    </a>
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('safi-flow-create'))"
                        class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition hover:scale-[1.02]"
                    >
                        {{ __('New flow') }}
                    </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div
        class="space-y-6"
        x-data="flowsPage(@js($flowCfg))"
        @open-delete.window="openDel($event.detail.id, $event.detail.name)"
        @open-flow-edit.window="openEdit($event.detail.id)"
        @safi-flow-create.window="openCreate()"
    >
        <form method="GET" action="{{ route('flows.index') }}" class="grid gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60 lg:grid-cols-7 lg:items-end" data-reveal>
            <div class="lg:col-span-2">
                <x-input-label for="q" :value="__('Search')" />
                <x-text-input id="q" class="mt-1 block w-full" type="search" name="q" :value="request('q')" placeholder="{{ __('Source or destination…') }}" />
            </div>
            <div>
                <x-input-label for="from" :value="__('From')" />
                <x-text-input id="from" class="mt-1 block w-full" type="date" name="from" :value="request('from')" />
            </div>
            <div>
                <x-input-label for="to" :value="__('To')" />
                <x-text-input id="to" class="mt-1 block w-full" type="date" name="to" :value="request('to')" />
            </div>
            <div>
                <x-input-label for="type" :value="__('Type')" />
                <select id="type" name="type" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                    <option value="">{{ __('All') }}</option>
                    @foreach (\App\Enums\FlowType::cases() as $t)
                        <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ $t->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="zone_id" :value="__('Zone')" />
                <select id="zone_id" name="zone_id" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                    <option value="">{{ __('All') }}</option>
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}" @selected((string) request('zone_id') === (string) $z->id)>{{ $z->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="material" :value="__('Material')" />
                <select id="material" name="material" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                    <option value="">{{ __('All') }}</option>
                    @foreach (\App\Enums\FlowMaterial::cases() as $m)
                        <option value="{{ $m->value }}" @selected(request('material') === $m->value)>{{ $m->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 lg:col-span-7">
                <x-primary-button class="rounded-xl">{{ __('Apply filters') }}</x-primary-button>
                <a href="{{ route('flows.index') }}" class="inline-flex items-center rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">{{ __('Reset') }}</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white/80 shadow-sm dark:border-slate-800/80 dark:bg-slate-900/60" data-reveal>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200/80 text-sm dark:divide-slate-800/80">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950/40 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">{{ __('Date') }}</th>
                            <th class="px-4 py-3">{{ __('Type') }}</th>
                            <th class="px-4 py-3">{{ __('Source') }}</th>
                            <th class="px-4 py-3">{{ __('Destination') }}</th>
                            <th class="px-4 py-3">{{ __('Material') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Qty (t)') }}</th>
                            <th class="px-4 py-3">{{ __('Zone') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody id="flows-tbody" class="divide-y divide-slate-200/70 dark:divide-slate-800/70">
                        @forelse ($flows as $flow)
                            @include('flows.partials.flow-row', ['flow' => $flow])
                        @empty
                            <tr data-empty-row>
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">{{ __('No flows match your filters.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $flows->links() }}</div>

        @if (auth()->user()->isAdmin())
            <div
                x-show="createOpen"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
                style="display: none;"
                @keydown.escape.window="createOpen = false"
            >
                <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-950" @click.outside="createOpen = false">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('New flow') }}</h3>
                    <form class="mt-4 space-y-4" @submit.prevent="submitCreate()">
                        <div>
                            <x-input-label for="m_src" :value="__('Source')" />
                            <x-text-input id="m_src" class="mt-1 block w-full" type="text" x-model="form.source" required />
                            <template x-if="errors.source"><p class="mt-1 text-sm text-rose-600" x-text="errors.source[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="m_dst" :value="__('Destination')" />
                            <x-text-input id="m_dst" class="mt-1 block w-full" type="text" x-model="form.destination" required />
                            <template x-if="errors.destination"><p class="mt-1 text-sm text-rose-600" x-text="errors.destination[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="m_qty" :value="__('Quantity (t)')" />
                            <x-text-input id="m_qty" class="mt-1 block w-full" type="number" step="0.01" min="0.01" x-model="form.quantity" required />
                            <template x-if="errors.quantity"><p class="mt-1 text-sm text-rose-600" x-text="errors.quantity[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="m_date" :value="__('Date')" />
                            <x-text-input id="m_date" class="mt-1 block w-full" type="date" x-model="form.date" required />
                        </div>
                        <div>
                            <x-input-label for="m_type" :value="__('Type')" />
                            <select id="m_type" x-model="form.type" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="t in cfg.types" :key="t.value">
                                    <option :value="t.value" x-text="t.label"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="m_zone" :value="__('Zone')" />
                            <select id="m_zone" x-model="form.zone_id" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="z in cfg.zones" :key="z.id">
                                    <option :value="z.id" x-text="z.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="m_material" :value="__('Material')" />
                            <select id="m_material" name="material" required x-model="form.material" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="m in cfg.materials" :key="m.value">
                                    <option :value="m.value" x-text="m.label"></option>
                                </template>
                            </select>
                            <template x-if="errors.material"><p class="mt-1 text-sm text-rose-600" x-text="errors.material[0]"></p></template>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300" @click="createOpen = false">{{ __('Cancel') }}</button>
                            <x-primary-button type="submit" class="rounded-xl" x-bind:disabled="saving"><span x-text="saving ? '{{ __('Saving…') }}' : '{{ __('Save') }}'"></span></x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div
                x-show="editOpen"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
                style="display: none;"
                @keydown.escape.window="editOpen = false"
            >
                <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-[2rem] border border-slate-200/80 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-950" @click.outside="editOpen = false">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Edit flow') }}</h3>
                    <form class="mt-4 space-y-4" @submit.prevent="submitEdit()">
                        <div>
                            <x-input-label for="e_src" :value="__('Source')" />
                            <x-text-input id="e_src" class="mt-1 block w-full" type="text" x-model="form.source" required />
                            <template x-if="errors.source"><p class="mt-1 text-sm text-rose-600" x-text="errors.source[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="e_dst" :value="__('Destination')" />
                            <x-text-input id="e_dst" class="mt-1 block w-full" type="text" x-model="form.destination" required />
                            <template x-if="errors.destination"><p class="mt-1 text-sm text-rose-600" x-text="errors.destination[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="e_qty" :value="__('Quantity (t)')" />
                            <x-text-input id="e_qty" class="mt-1 block w-full" type="number" step="0.01" min="0.01" x-model="form.quantity" required />
                            <template x-if="errors.quantity"><p class="mt-1 text-sm text-rose-600" x-text="errors.quantity[0]"></p></template>
                        </div>
                        <div>
                            <x-input-label for="e_date" :value="__('Date')" />
                            <x-text-input id="e_date" class="mt-1 block w-full" type="date" x-model="form.date" required />
                        </div>
                        <div>
                            <x-input-label for="e_type" :value="__('Type')" />
                            <select id="e_type" x-model="form.type" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="t in cfg.types" :key="'e'+t.value">
                                    <option :value="t.value" x-text="t.label"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="e_zone" :value="__('Zone')" />
                            <select id="e_zone" x-model="form.zone_id" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="z in cfg.zones" :key="'e'+z.id">
                                    <option :value="z.id" x-text="z.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="e_material" :value="__('Material')" />
                            <select id="e_material" name="material" required x-model="form.material" class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100">
                                <template x-for="m in cfg.materials" :key="'e'+m.value">
                                    <option :value="m.value" x-text="m.label"></option>
                                </template>
                            </select>
                            <template x-if="errors.material"><p class="mt-1 text-sm text-rose-600" x-text="errors.material[0]"></p></template>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300" @click="editOpen = false">{{ __('Cancel') }}</button>
                            <x-primary-button type="submit" class="rounded-xl" x-bind:disabled="saving"><span x-text="saving ? '{{ __('Saving…') }}' : '{{ __('Save') }}'"></span></x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div
            x-show="delOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
            style="display: none;"
            @keydown.escape.window="delOpen = false"
        >
            <div class="w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-950" @click.outside="delOpen = false">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Delete flow?') }}</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300" x-text="delName"></p>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" class="rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-sm font-semibold dark:border-slate-800 dark:bg-slate-900" @click="delOpen = false">{{ __('Cancel') }}</button>
                    <x-danger-button type="button" class="rounded-xl" @click="runDelete()">{{ __('Confirm delete') }}</x-danger-button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
