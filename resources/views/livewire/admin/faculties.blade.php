<div class="p-6 sm:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row gap-4">
        <flux:heading size="xl">{{ __('admin.faculties') }}</flux:heading>
        <div class="sm:ml-auto">
            <flux:button
                variant="primary"
                icon="plus"
                wire:navigate
                href="{{ route('admin.faculties.add') }}"
            >
                {{ __('admin.addFaculty') }}
            </flux:button>
        </div>
    </div>

    <div>
        @if(count($faculties) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('admin.title') }}</flux:table.column>
                    <flux:table.column><span class="sr-only">{{ __('admin.options') }}</span></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($faculties as $faculty)
                        <flux:table.row>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $faculty->title_en }}
                                @else
                                    {{ $faculty->title_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell class="flex justify-end">
                                <flux:dropdown>
                                    <flux:button size="sm" icon="ellipsis-vertical" title="{{ __('common.options') }}" />
                                    <flux:menu>
                                        <flux:menu.item
                                            wire:navigate
                                            href="{{ route('admin.faculties.edit', ['id' => $faculty->id]) }}"
                                            icon="pencil"
                                            title="{{ __('common.edit') }}"
                                        >
                                            {{ __('common.edit') }}
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
            
            <div class="pagination">
                <flux:pagination :paginator="$faculties" />
            </div>
        @else
            <flux:callout variant="warning" icon="circle-alert" heading="{{ __('admin.noFaculties') }}" />
        @endif
    </div>
</div>
