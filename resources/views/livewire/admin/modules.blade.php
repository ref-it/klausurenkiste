<div class="p-6 sm:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row gap-4">
        <flux:heading size="xl">{{ __('admin.modules') }}</flux:heading>
        <div class="sm:ml-auto">
            <flux:button variant="primary" icon="plus"
                wire:navigate
                href="{{ route('admin.modules.add') }}"
            >
                {{ __('admin.addModule') }}
            </flux:button>
        </div>
    </div>

    <div>
        @if(count($modules) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('admin.title') }}</flux:table.column>
                    <flux:table.column>{{ __('admin.faculty') }}</flux:table.column>
                    <flux:table.column><span class="sr-only">{{ __('admin.option') }}</span></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($modules as $module)
                        <flux:table.row>
                            <flux:table.cell>{{ $module->title }}</flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $module->faculty_en }}
                                @else
                                    {{ $module->faculty_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell class="flex justify-end">
                                <flux:dropdown>
                                    <flux:button size="sm" icon="ellipsis-vertical" title="{{ __('common.options') }}" />
                                    <flux:menu>
                                        <flux:menu.item
                                            wire:navigate
                                            href="{{ route('admin.modules.edit', ['id' => $module->id]) }}"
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
                <flux:pagination :paginator="$modules" />
            </div>
        @else
            <flux:callout variant="warning" icon="circle-alert" heading="{{ __('admin.noModules') }}" />
        @endif
    </div>
</div>
