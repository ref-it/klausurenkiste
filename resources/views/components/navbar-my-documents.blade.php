<div class="mb-4 border-b border-zinc-200 dark:border-zinc-700">
    <flux:navbar class="-mb-[1px]">
        <flux:navbar.item wire:navigate href="{{ route('documents.my') }}" badge="{{ $documents }}">{{ __('documents.documents') }}</flux:navbar.item>
        <flux:navbar.item wire:navigate href="{{ route('documents.my-pending-changes') }}" badge="{{ $pendingChanges }}">{{ __('documents.pendingChanges') }}</flux:navbar.item>
    </flux:navbar>
</div>