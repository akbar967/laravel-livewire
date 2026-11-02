<x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1 text-center">
            <flux:heading size="xl">{{ __('Forgot your password?') }}</flux:heading>
            <flux:subheading>{{ __('No problem. Just enter your email and we will send you a password reset link.') }}</flux:subheading>
        </div>

        @if (session('status'))
            <div class="text-center text-sm font-medium text-green-600 dark:text-green-400">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                type="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Email password reset link') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Or, return to') }}</span>
            <flux:link :href="route('login')" wire:navigate>
                {{ __('log in') }}
            </flux:link>
        </div>
    </div>
</x-layouts::auth>

