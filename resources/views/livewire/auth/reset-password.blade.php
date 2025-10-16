<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Obnovit heslo')" :description="__('Prosím zadejte své nové heslo níže')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="resetPassword" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('E-mail')"
            type="email"
            required
            autocomplete="email"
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
                {{ __('Obnovit heslo') }}
            </flux:button>
        </div>
    </form>
</div>
