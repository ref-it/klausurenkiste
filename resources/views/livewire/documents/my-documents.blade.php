<div class="p-6 sm:px-8 space-y-4">
    <flux:heading size="xl">{{ __('profile.myDocuments') }}</flux:heading>

    <x-navbar-my-documents :documents="$documents->total()" :pendingChanges="$pendingChangesCount" />

    <div>
        @if(count($documents) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('admin.title') }}</flux:table.column>
                    <flux:table.column>{{ __('documents.module') }}</flux:table.column>
                    <flux:table.column>{{ __('admin.faculty') }}</flux:table.column>
                    <flux:table.column>{{ __('documents.review') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($documents as $doc)
                        <flux:table.row>
                            <flux:table.cell>
                                <flux:link wire:navigate href="{{ route('documents.view', ['id' => $doc->id]) }}">{{ $doc->title }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:link wire:navigate href="{{ route('modules.documents', ['id' => $doc->module_id]) }}">{{ $doc->module }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $doc->faculty_en }}
                                @else
                                    {{ $doc->faculty_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @if($doc->rejected)
                                    <flux:icon name="circle-x" class="text-red-600 dark:text-red-300" title="{{ __('documents.rejected') }}" />
                                    <span class="sr-only">{{ __('documents.rejected') }}</span>
                                @elseif($doc->approved)
                                    <flux:icon name="circle-check" class="text-green-600 dark:text-green-500" title="{{ __('documents.approved') }}" />
                                    <span class="sr-only">{{ __('documents.approved') }}</span>
                                @else
                                    <flux:icon name="circle-dot" class="text-zinc-600 dark:text-zinc-300" title="{{ __('documents.pending') }}" />
                                    <span class="sr-only">{{ __('documents.pending') }}</span>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell class="flex justify-end gap-2">
                                <flux:button
                                    variant="primary"
                                    size="sm"
                                    icon="eye"
                                    wire:navigate
                                    href="{{ route('documents.view', ['id' => $doc->id]) }}"
                                >
                                    {{ __('common.view') }}
                                </flux:button>
                                @if($doc->approved)
                                    <flux:button size="sm" icon="pencil" wire:navigate href="{{ route('documents.edit', ['id' => $doc->id]) }}">{{ __('common.edit') }}</flux:button>
                                @endif
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <div class="pagination">
                <flux:pagination :paginator="$documents" />
            </div>
        @else
            <flux:callout variant="warning" icon="circle-alert" heading="{{ __('admin.noDocuments') }}" />
        @endif
    </div>
</div>
