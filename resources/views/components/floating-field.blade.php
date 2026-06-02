@props([
    'id',
    'label',
    'type' => 'text',
    'name',
    'value' => '',
    'autocomplete' => null,
    'required' => false,
    'autofocus' => false,
    'errorKey' => null,
])

@php($errorKey = $errorKey ?? $name)
@php($displayValue = $type === 'password' ? '' : old($name, $value))

<div class="group relative">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $displayValue }}"
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($required) required @endif
        @if($autofocus) autofocus @endif
        placeholder=" "
        class="peer block w-full rounded-2xl border border-white/10 bg-white/5 px-4 pb-2.5 pt-6 text-sm text-white shadow-inner shadow-black/20 outline-none ring-0 transition duration-200 placeholder:text-transparent focus:border-cyan-400/50 focus:bg-white/10 focus:shadow-[0_0_0_3px_rgba(34,211,238,0.15)] dark:border-slate-700/80 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-cyan-500/40"
    />
    <label
        for="{{ $id }}"
        class="pointer-events-none absolute start-4 top-1/2 z-10 origin-[0] -translate-y-1/2 text-sm text-slate-400 transition-all duration-200 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:text-sm peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs peer-focus:font-semibold peer-focus:text-cyan-300 peer-[:not(:placeholder-shown)]:top-2 peer-[:not(:placeholder-shown)]:-translate-y-0 peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:text-slate-300 dark:peer-focus:text-cyan-200"
    >
        {{ $label }}
    </label>
    @if($errors->has($errorKey))
        <ul class="mt-2 space-y-1 text-sm text-rose-300">
            @foreach ($errors->get($errorKey) as $msg)
                <li>{{ $msg }}</li>
            @endforeach
        </ul>
    @endif
</div>
