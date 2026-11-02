<x-layouts::auth :title="__('Confirm password')">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1 text-center">
            <flux:heading size="xl">{{ __('Confirm your password') }}</flux:heading>
            <flux:subheading>{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</flux:subheading>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Password"
                viewable
                autofocus
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Confirm') }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>

