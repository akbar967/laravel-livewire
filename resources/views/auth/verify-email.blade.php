<x-layouts::auth :title="__('Verify email')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1 text-center">
            <flux:heading size="xl">{{ __('Verify your email') }}</flux:heading>
            <flux:subheading>{{ __("Thanks for signing up! Please verify your email by clicking the link we sent you. If you didn't receive it, we can send another.") }}</flux:subheading>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="text-center text-sm font-medium text-green-600 dark:text-green-400">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="flex flex-col gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Resend verification email') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="w-full">
                    {{ __('Log out') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>

