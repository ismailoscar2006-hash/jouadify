<x-guest-layout>
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('Register') }}</h1>
        <p class="mt-2 text-sm text-slate-400">{{ __('Create your SAFI Logistics account in seconds.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <x-floating-field id="name" name="name" type="text" :label="__('Name')" :value="old('name')" autocomplete="name" :required="true" :autofocus="true" />

        <x-floating-field id="email" name="email" type="email" :label="__('Email')" :value="old('email')" autocomplete="username" :required="true" />

        <x-floating-field id="password" name="password" type="password" :label="__('Password')" autocomplete="new-password" :required="true" />

        <x-floating-field id="password_confirmation" name="password_confirmation" type="password" :label="__('Confirm Password')" autocomplete="new-password" :required="true" error-key="password_confirmation" />

        <div class="pt-2">
            <x-primary-button class="flex w-full justify-center rounded-2xl py-3 text-sm font-semibold normal-case tracking-normal shadow-lg shadow-sky-500/20">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-slate-400">
            {{ __('Already registered?') }}
            <a href="{{ route('login') }}" class="font-semibold text-cyan-300 transition hover:text-white">{{ __('Login') }}</a>
        </p>
    </form>
</x-guest-layout>
