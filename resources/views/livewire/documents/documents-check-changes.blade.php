<div class="p-6 sm:px-8 space-y-6">
    <flux:heading size="xl">{{ __('admin.checkChangedDocument') }}</flux:heading>

    <flux:table>
        <flux:table.columns>
            <flux:table.column></flux:table.column>
            <flux:table.column>{{ __('documents.current') }}</flux:table.column>
            <flux:table.column>{{ __('documents.new') }}</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            <flux:table.row>
                <flux:table.cell>
                    <div class="flex gap-2 items-center">
                        <span class="font-bold">{{ __('admin.title') }}</span>
                        @if($oldDocument->title !== $newDocument->title)
                            <flux:icon.circle-alert variant="micro" class="text-red-600" />
                        @endif
                    </div>
                </flux:table.cell>
                <flux:table.cell>{{ $oldDocument->title }}</flux:table.cell>
                <flux:table.cell>{{ $newDocument->title }}</flux:table.cell>
            </flux:table.row>
            <flux:table.row>
                <flux:table.cell>
                    <div class="flex gap-2 items-center">
                        <span class="font-bold">{{ __('documents.module') }}<span class="font-bold">
                        @if($oldDocument->module_id !== $newDocument->module_id)
                            <flux:icon.circle-alert variant="micro" class="text-red-600" />
                        @endif
                    </div>
                </flux:table.cell>
                <flux:table.cell>
                    <flux:link wire:navigate href="{{ route('modules.documents', ['id' => $oldDocument->module_id]) }}">{{ $oldDocument->module }}</flux:link>
                </flux:table.cell>
                <flux:table.cell>
                    <flux:link wire:navigate href="{{ route('modules.documents', ['id' => $newDocument->module_id]) }}">{{ $newDocument->module }}</flux:link>
                </flux:table.cell>
            </flux:table.row>
            <flux:table.row>
                <flux:table.cell>
                    <div class="flex gap-2 items-center">
                        <span class="font-bold">{{ __('documents.semester') }}<span class="font-bold">
                        @if($oldDocument->semester_id !== $newDocument->semester_id)
                            <flux:icon.circle-alert variant="micro" class="text-red-600" />
                        @endif
                    </div>
                </flux:table.cell>
                <flux:table.cell>
                    @if(app()->getLocale() === "en")
                        {{ $oldDocument->semester_en }}
                    @else
                        {{ $oldDocument->semester_de }}
                    @endif
                </flux:table.cell>
                <flux:table.cell>
                    @if(app()->getLocale() === "en")
                        {{ $newDocument->semester_en }}
                    @else
                        {{ $newDocument->semester_de }}
                    @endif
                </flux:table.cell>
            </flux:table.row>
            <flux:table.row>
                <flux:table.cell>
                    <div class="flex gap-2 items-center">
                        <span class="font-bold">{{ __('documents.documentType') }}<span class="font-bold">
                        @if($oldDocument->doctype_id !== $newDocument->doctype_id)
                            <flux:icon.circle-alert variant="micro" class="text-red-600" />
                        @endif
                    </div>
                </flux:table.cell>
                <flux:table.cell>
                    @if(app()->getLocale() === "en")
                        {{ $oldDocument->doctype_en }}
                    @else
                        {{ $oldDocument->doctype_de }}
                    @endif
                </flux:table.cell>
                <flux:table.cell>
                    @if(app()->getLocale() === "en")
                        {{ $newDocument->doctype_en }}
                    @else
                        {{ $newDocument->doctype_de }}
                    @endif
                </flux:table.cell>
            </flux:table.row>
            <flux:table.row>
                <flux:table.cell>
                    <div class="flex gap-2 items-center">
                        <span class="font-bold">{{ __('admin.description') }}<span class="font-bold">
                        @if($oldDocument->description !== $newDocument->description)
                            <flux:icon.circle-alert variant="micro" class="text-red-600" />
                        @endif
                    </div>
                </flux:table.cell>
                <flux:table.cell>{!! $oldDocument->description !!}</flux:table.cell>
                <flux:table.cell>{!! $newDocument->description !!}</flux:table.cell>
            </flux:table.row>
        </flux:table.rows>
    </flux:table>

    <div class="flex justify-end gap-2">
        <flux:button icon="ban" wire:navigate href="{{ route('review.edited') }}">{{ __('common.cancel') }}</flux:button>
        <flux:modal.trigger name="reject">
            <flux:button variant="danger" icon="file-x">{{ __('common.reject') }}</flux:button>
        </flux:modal.trigger>
        <flux:button variant="primary" icon="file-check" wire:click="approve">{{ __('admin.approve') }}</flux:button>
    </div>

    <flux:modal name="reject" class="md:w-[25rem]">
        <flux:heading size="lg" class="mb-4">{{ __('common.reject') }}</flux:heading>
        <flux:text>{{ __('admin.rejectChangesQuestion') }}</flux:text>
        <div class="flex justify-end gap-4 mt-8">
            <flux:button icon="ban" x-on:click="$flux.modal('reject').close()">{{ __('common.cancel') }}</flux:button>
            <flux:button variant="primary" icon="file-x" wire:click="reject">{{ __('common.reject') }}</flux:button>
        </div>
    </flux:modal>
</div>
