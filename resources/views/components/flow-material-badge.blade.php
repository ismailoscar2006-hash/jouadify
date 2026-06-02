@props([
    'material' => null,
    'raw' => null,
])

@php
    use App\Enums\FlowMaterial;

    $enum = $material instanceof FlowMaterial
        ? $material
        : FlowMaterial::tryFrom((string) ($raw ?? ''));
@endphp

@if (! $enum)
    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500 ring-1 ring-inset ring-slate-500/10 dark:bg-slate-800 dark:text-slate-400 dark:ring-slate-600/40">—</span>
@else
    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $enum->badgeClasses() }}">
        {{ $enum->label() }}
    </span>
@endif
