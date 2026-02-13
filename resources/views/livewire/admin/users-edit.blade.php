<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl">{{ __('admin.editUser') }}</flux:heading>

    <div class="grid sm:grid-cols-2 gap-6">
        <flux:field>
            <flux:label>{{ __('admin.firstname') }}</flux:label>
            <flux:input type="text" wire:model="firstname" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('admin.lastname') }}</flux:label>
            <flux:input type="text" wire:model="lastname" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('admin.username') }}</flux:label>
            <flux:input type="text" wire:model="username" disabled />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('admin.credits') }}</flux:label>
            <flux:input type="number" wire:model="credits" />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('admin.publicVisibility') }}</flux:label>
            <flux:switch wire:model="visibilityPublic" />
        </flux:field>
    </div>
    
    <div class="flex gap-2 justify-end">
        <flux:button icon="ban" wire:navigate href="{{ route('admin.users') }}">{{ __('common.cancel') }}</flux:button>
        <flux:button variant="primary" icon="save" wire:click="save">{{ __('common.save') }}</flux:button>
    </div>
</div>
