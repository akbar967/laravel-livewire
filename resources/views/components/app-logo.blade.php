@props([
    'sidebar' => false,
])

<a {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    <x-app-logo-icon class="size-6" />
    <span class="font-semibold text-neutral-900 dark:text-neutral-100">{{ config('app.name', 'Laravel') }}</span>
</a>

