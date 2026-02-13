<div class="p-6 sm:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row gap-4">
        <flux:heading size="xl">{{ __('admin.modules') }}</flux:heading>
    </div>

    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden" x-data="{ expanded: false }">
        <button class="bg-zinc-100 dark:bg-zinc-800 px-4 py-3 font-semibold flex w-full cursor-pointer" @click="expanded = !expanded">
            <flux:icon name="funnel" class="mr-3 text-zinc-500 dark:text-white/80" />
            <span>{{ __('documents.filterResults') }}</span>
            <flux:icon name="chevron-down" class="ml-auto text-zinc-500 dark:text-white/80" x-show="!expanded" />
            <flux:icon name="chevron-up" class="ml-auto text-zinc-500 dark:text-white/80" x-show="expanded" />
        </button>

        <div class="grid sm:grid-cols-2 gap-6 px-4 pt-3 pb-4 border-t border-zinc-200 dark:border-zinc-700" x-show="expanded" x-collapse>
            <div>
                <flux:input icon="search" label="{{ __('documents.module') }}" wire:model.live="moduleTitle" clearable />
            </div>
            <div>
                <flux:pillbox wire:model.change="faculty" multiple searchable label="{{ __('documents.faculties') }}" placeholder="{{ __('documents.selectFaculties') }}">
                    @foreach($faculties as $faculty)
                        <flux:pillbox.option value="{{ $faculty->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $faculty->title_en }}
                            @else
                                {{ $faculty->title_de }}
                            @endif
                        </flux:pillbox.option>
                    @endforeach
                </flux:pillbox>
            </div>
        </div>
    </div>

    <div>
        @if(count($modules) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'modules.title'"
                        :direction="$sortDirection"
                        wire:click="sort('modules.title')"
                    >
                        {{ __('admin.title') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'faculty_de'"
                        :direction="$sortDirection"
                        wire:click="sort('faculty_de')"
                    >
                        {{ __('admin.faculty') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'documents_available_count'"
                        :direction="$sortDirection"
                        wire:click="sort('documents_available_count')"
                    >
                        {{ __('documents.documents') }}
                    </flux:table.column>
                    <flux:table.column><span class="sr-only">{{ __('admin.option') }}</span></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($modules as $module)
                        <flux:table.row>
                            <flux:table.cell>
                                <flux:link wire:navigate href="{{ route('modules.documents', ['id' => $module->id]) }}">{{ $module->title }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $module->faculty_en }}
                                @else
                                    {{ $module->faculty_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>{{ $module->documents_available_count }}</flux:table.cell>
                            <flux:table.cell class="flex justify-end gap-2">
                                <flux:button
                                    variant="primary"
                                    size="sm"
                                    icon="eye"
                                    wire:navigate
                                    href="{{ route('modules.documents', ['id' => $module->id]) }}"
                                >
                                    {{ __('common.view') }}
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <div class="pagination">
                <flux:pagination :paginator="$modules" />
            </div>
        @else
            <flux:callout variant="warning" icon="circle-alert" heading="{{ __('documents.noModules') }}" />
        @endif
    </div>
</div>
