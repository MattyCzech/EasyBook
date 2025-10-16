 <div class="flex flex-col gap-6">
    <x-auth-header :title="__('Zapomenuté heslo')" :description="__('Zadejte svou e-mailovou adresu pro obdržení odkazu na obnovení hesla')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('E-mailová adresa')"
            type="email"
            required
            autofocus
            placeholder="email@example.com"
        />

        <flux:button variant="primary" type="submit" class="w-full">{{ __('Odeslat odkaz pro obnovení hesla') }}</flux:button>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
        <span>{{ __('Nebo se vraťte k') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('přihlášení') }}</flux:link>
    </div>
</div>
