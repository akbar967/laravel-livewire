<x-layouts::auth :title="__('Two-factor challenge')">
    <div class="flex flex-col gap-6" x-data="{ recovery: false }">
        <div class="flex flex-col gap-1 text-center">
            <flux:heading size="xl">{{ __('Two-factor confirmation') }}</flux:heading>
            <flux:subheading x-show="!recovery">
                {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
            </flux:subheading>
            <flux:subheading x-show="recovery" x-cloak>
                {{ __('Please confirm access to your account by entering one of your emergency recovery codes.') }}
            </flux:subheading>
        </div>

        <form method="POST" action="{{ route('two-factor.login') }}" class="flex flex-col gap-6">
            @csrf

            <div x-show="!recovery">
                <flux:input
                    name="code"
                    :label="__('Code')"
                    type="text"
                    inputmode="numeric"
                    autofocus
                    autocomplete="one-time-code"
                    placeholder="000000"
                />
            </div>

            <div x-show="recovery" x-cloak>
                <flux:input
                    name="recovery_code"
                    :label="__('Recovery code')"
                    type="text"
                    autocomplete="one-time-code"
                    placeholder="abcdef-98765"
                />
            </div>

            <div class="flex items-center justify-between">
                <button
                    type="button"
                    class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline cursor-pointer"
                    x-show="!recovery"
                    x-on:click="recovery = true"
                >
                    {{ __('Use a recovery code') }}
                </button>

                <button
                    type="button"
                    class="text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 underline cursor-pointer"
                    x-show="recovery"
                    x-cloak
                    x-on:click="recovery = false"
                >
                    {{ __('Use an authentication code') }}
                </button>
            </div>

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Log in') }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>

