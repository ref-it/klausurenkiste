<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl">{{ __('profile.unlockedDocuments') }}</flux:heading>

    <div> 
        @if(count($documents) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('admin.title') }}</flux:table.column>
                    <flux:table.column>{{ __('documents.module') }}</flux:table.column>
                    <flux:table.column>{{ __('admin.faculty') }}</flux:table.column>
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
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
            
            <div class="pagination">
                <flux:pagination :paginator="$documents" />
            </div>
        @else
            <flux:callout variant="info" icon="info" heading="{{ __('documents.noUnlockedDocuments') }}" />
        @endif
    </div>
</div>
