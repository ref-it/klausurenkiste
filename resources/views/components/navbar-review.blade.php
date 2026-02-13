<div class="mb-4 border-b border-zinc-200 dark:border-zinc-700">
    <flux:navbar class="-mb-[1px]">
        <flux:navbar.item wire:navigate href="{{ route('review.new') }}" badge="{{ $newDocuments }}">{{ __('documents.newDocuments') }}</flux:navbar.item>
        <flux:navbar.item wire:navigate href="{{ route('review.edited') }}" badge="{{ $editedDocuments }}">{{ __('documents.editedDocuments') }}</flux:navbar.item>
        <flux:navbar.item wire:navigate href="{{ route('review.rejected') }}" badge="{{ $rejectedDocuments }}">{{ __('documents.rejectedDocuments') }}</flux:navbar.item>
    </flux:navbar>
</div>