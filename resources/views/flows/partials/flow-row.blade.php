<tr class="flow-row transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40" data-flow-id="{{ $flow->id }}">
    <td class="whitespace-nowrap px-4 py-3 text-slate-700 dark:text-slate-200">{{ $flow->date->format('Y-m-d') }}</td>
    <td class="px-4 py-3">
        @php
            $badge = match ($flow->type) {
                \App\Enums\FlowType::Entry => 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20 dark:text-emerald-300',
                \App\Enums\FlowType::Exit => 'bg-orange-500/10 text-orange-700 ring-orange-500/20 dark:text-orange-300',
                default => 'bg-sky-500/10 text-sky-700 ring-sky-500/20 dark:text-sky-300',
            };
        @endphp
        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $badge }}">{{ $flow->type->label() }}</span>
    </td>
    <td class="px-4 py-3 text-slate-800 dark:text-slate-100">{{ $flow->source }}</td>
    <td class="px-4 py-3 text-slate-800 dark:text-slate-100">{{ $flow->destination }}</td>
    <td class="px-4 py-3">
        <x-flow-material-badge :material="$flow->material" :raw="$flow->getRawOriginal('material')" />
    </td>
    <td class="px-4 py-3 text-right font-semibold text-slate-900 dark:text-white">{{ number_format((float) $flow->quantity, 2) }}</td>
    <td class="px-4 py-3 text-slate-700 dark:text-slate-200">{{ $flow->zone->name }}</td>
    <td class="px-4 py-3 text-right">
        <div class="inline-flex items-center gap-2">
            <a href="{{ route('flows.show', $flow) }}" class="font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-300">{{ __('View') }}</a>
            @if (auth()->user()->isAdmin())
                <button type="button" class="font-semibold text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white" @click="$dispatch('open-flow-edit', { id: {{ $flow->id }} })">{{ __('Edit') }}</button>
                <button
                    type="button"
                    class="font-semibold text-rose-600 hover:text-rose-500"
                    @click="$dispatch('open-delete', { id: {{ $flow->id }}, name: @js($flow->source.' → '.$flow->destination) })"
                >
                    {{ __('Delete') }}
                </button>
            @endif
        </div>
    </td>
</tr>
