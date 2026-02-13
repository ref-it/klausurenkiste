<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl">{{ __('admin.addSemester') }}</flux:heading>

    <div class="space-y-6">
        <flux:field>
            <flux:label>{{ __('admin.title') }} (DE)</flux:label>
            <flux:input type="text" wire:model="titleDE" autofocus />
            <flux:error name="titleDE" />
        </flux:field>
        <flux:field>
            <flux:label>{{ __('admin.title') }} (EN)</flux:label>
            <flux:input type="text" wire:model="titleEN" />
            <flux:error name="titleEN" />
        </flux:field>
    </div>
    
    <div class="flex gap-2 justify-end">
        <flux:button icon="ban" wire:navigate href="{{ route('admin.semesters') }}">{{ __('common.cancel') }}</flux:button>
        <flux:button variant="primary" icon="plus" wire:click="save">{{ __('common.add') }}</flux:button>
    </div>
</div>
