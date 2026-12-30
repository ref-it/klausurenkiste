<div class="p-6 sm:px-8 space-y-4">
    <flux:heading size="xl">{{ __('profile.myDocuments') }}</flux:heading>

    <x-navbar-my-documents :documents="$allDocumentsCount" :pendingChanges="$pendingChangesCount" />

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
                        <flux:table.row wire:key="change-{{ $doc->id }}">
                            <flux:table.cell>
                                <flux:link wire:navigate href="{{ route('documents.edit', ['id' => $doc->document]) }}">{{ $doc->title }}</flux:link>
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
                                @if($doc->status === \App\Enums\ReviewStatus::Approved)
                                    <flux:badge color="green" icon="circle-check">{{ __('documents.approved') }}</flux:badge>
                                @elseif($doc->status === \App\Enums\ReviewStatus::Rejected)
                                    <flux:badge color="red" icon="circle-x">{{ __('documents.rejected') }}</flux:badge>
                                @else
                                    <flux:badge color="zinc" icon="circle-dot">{{ __('documents.pending') }}</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell class="flex justify-end gap-2">
                                @if($doc->owner === auth()->id() || ($doc->approved && !$doc->rejected && !$doc->getAttribute('hidden')))
                                    <flux:button
                                        variant="primary"
                                        size="sm"
                                        icon="eye"
                                        wire:navigate
                                        href="{{ route('documents.view', ['id' => $doc->document]) }}"
                                    >
                                        {{ __('common.view') }}
                                    </flux:button>
                                @endif
                                <flux:button size="sm" icon="pencil" wire:navigate href="{{ route('documents.edit', ['id' => $doc->document]) }}">{{ __('common.edit') }}</flux:button>
                                @if($doc->status === \App\Enums\ReviewStatus::Pending)
                                    <flux:button size="sm" variant="danger" icon="trash-2" wire:click="withdraw({{ $doc->id }})" wire:confirm="{{ __('documents.withdrawQuestion') }}">{{ __('documents.withdraw') }}</flux:button>
                                @else
                                    <flux:button size="sm" icon="x" wire:click="dismiss({{ $doc->id }})">{{ __('documents.dismiss') }}</flux:button>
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
            <flux:callout variant="info" icon="info" heading="{{ __('documents.noChanges') }}" />
        @endif
    </div>
</div>
