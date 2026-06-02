<x-guest-layout>
    <x-auth-session-status class="mb-6 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100" :status="session('status')" />

    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('Login') }}</h1>
        <p class="mt-2 text-sm text-slate-400">{{ __('Sign in to continue to your dashboard.') }}</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <x-floating-field id="email" name="email" type="email" :label="__('Email')" :value="old('email')" autocomplete="username" :required="true" :autofocus="true" />

        <x-floating-field id="password" name="password" type="password" :label="__('Password')" autocomplete="current-password" :required="true" />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-200 transition hover:border-cyan-400/30 hover:bg-white/10">
                <input id="remember_me" type="checkbox" class="rounded border-white/20 bg-white/10 text-sky-500 shadow focus:ring-sky-400/40" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-cyan-300/90 underline-offset-4 transition hover:text-white hover:underline" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="flex w-full justify-center rounded-2xl py-3 text-sm font-semibold normal-case tracking-normal shadow-lg shadow-sky-500/20">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-slate-400">
            {{ __('No account?') }}
            <a href="{{ route('register') }}" class="font-semibold text-cyan-300 transition hover:text-white">{{ __('Inscription') }}</a>
        </p>
    </form>
</x-guest-layout>
