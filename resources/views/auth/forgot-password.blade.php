<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('Reset password') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-400">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-6 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <x-floating-field id="email" name="email" type="email" :label="__('Email')" :value="old('email')" autocomplete="username" :required="true" :autofocus="true" />

        <div class="pt-2">
            <x-primary-button class="flex w-full justify-center rounded-2xl py-3 text-sm font-semibold normal-case tracking-normal shadow-lg shadow-sky-500/20">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-slate-400">
            <a href="{{ route('login') }}" class="font-semibold text-cyan-300 transition hover:text-white">{{ __('Back to login') }}</a>
        </p>
    </form>
</x-guest-layout>
