<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Vytvořit účet')" :description="__('Zadejte své údaje níže pro vytvoření účtu')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <flux:input
            wire:model="name"
            :label="__('Jméno')"
            type="text"
            required
            autofocus
            autocomplete="name"
            :placeholder="__('Celé jméno')"
        />

        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('E-mailová adresa')"
            type="email"
            required
            autocomplete="email"
            placeholder="email@example.com"
        />

        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Heslo')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Heslo')"
            viewable
        />

        <!-- Confirm Password -->
        <flux:input
            wire:model="password_confirmation"
            :label="__('Potvrdit heslo')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Potvrdit heslo')"
            viewable
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Vytvořit účet') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        <span>{{ __('Už máte účet?') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('Přihlásit se') }}</flux:link>
    </div>
</div>
