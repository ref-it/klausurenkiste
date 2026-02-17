<div class="p-6 sm:px-8 space-y-8">
    <div class="space-y-4">
        <flux:heading size="xl">{{ $module->title }}</flux:heading>
        <div class="flex gap-2">
            <flux:badge color="{{ config('app.color_accent') }}">
                @if(app()->getLocale() === "en")
                    {{ $module->faculty_en }}
                @else
                    {{ $module->faculty_de }}
                @endif->count()
            </flux:badge>
            <flux:badge color="{{ config('app.color_accent') }}">{{ $documents->total() }} {{ trans_choice('documents.documentsWithCount', $documents->total()) }}</flux:badge>
        </div>
    </div>

    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden" x-data="{ expanded: false }">
        <button class="bg-zinc-100 dark:bg-zinc-800 px-4 py-3 font-semibold flex w-full cursor-pointer" @click="expanded = !expanded">
            <flux:icon name="funnel" class="mr-3 text-zinc-500 dark:text-white/80" />
            <span>{{ __('documents.filterResults') }}</span>
            <flux:icon name="chevron-down" class="ml-auto text-zinc-500 dark:text-white/80" x-show="!expanded" />
            <flux:icon name="chevron-up" class="ml-auto text-zinc-500 dark:text-white/80" x-show="expanded" />
        </button>

        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6 px-4 pt-3 pb-4 border-t border-zinc-200 dark:border-zinc-700" x-show="expanded" x-collapse>
            <div>
                <flux:input icon="search" label="{{ __('admin.title') }}" wire:model.live="documentTitle" clearable />
            </div>
            <div>
                <flux:pillbox multiple searchable wire:model.change="documentType" label="{{ __('documents.documentType') }}" placeholder="{{ __('documents.selectDocumentTypes') }}">
                    @foreach($doctypes as $doctype)
                        <flux:pillbox.option value="{{ $doctype->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $doctype->title_en }}
                            @else
                                {{ $doctype->title_de }}
                            @endif
                        </flux:pillbox.option>
                    @endforeach
                </flux:pillbox>
            </div>
            <div>
                <flux:pillbox multiple searchable wire:model.change="semester" label="{{ __('documents.semester') }}" placeholder="{{ __('documents.selectSemesters') }}">
                    @foreach($semesters as $semester)
                        <flux:pillbox.option value="{{ $semester->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $semester->title_en }}
                            @else
                                {{ $semester->title_de }}
                            @endif
                        </flux:pillbox.option>
                    @endforeach
                </flux:pillbox>
            </div>
            <div>
                <flux:field>
                    <flux:label>{{ __('documents.downloads') }}</flux:label>
                    <flux:input.group>
                        <flux:select class="max-w-fit" wire:model.change="downloadsRelation">
                            <flux:select.option value=">=">≥</flux:select.option>
                            <flux:select.option value=">">></flux:select.option>
                            <flux:select.option value="<=">≤</flux:select.option>
                            <flux:select.option value="<"><</flux:select.option>
                            <flux:select.option value="=">=</flux:select.option>
                            <flux:select.option value="!=">≠</flux:select.option>
                        </flux:select>
                        <flux:input type="number" wire:model.live="downloads" clearable min="0" />
                    </flux:input.group>
                </flux:field>
            </div>
            <div>
                <flux:field>
                    <flux:label>{{ __('documents.submittedOn') }}</flux:label>
                    <flux:input.group>
                        <flux:select class="max-w-fit" wire:model.change="submissionDateRelation">
                            <flux:select.option value=">=">≥</flux:select.option>
                            <flux:select.option value=">">></flux:select.option>
                            <flux:select.option value="<=">≤</flux:select.option>
                            <flux:select.option value="<"><</flux:select.option>
                            <flux:select.option value="=">=</flux:select.option>
                            <flux:select.option value="!=">≠</flux:select.option>
                        </flux:select>
                        <flux:input type="date" wire:model.live="submissionDate" clearable min="0" />
                    </flux:input.group>
                </flux:field>
            </div>
        </div>
    </div>

    <div>
        @if(count($documents) > 0)
            <flux:table class="-mt-2">
                <flux:table.columns>
                    <flux:table.column class="w-8 pr-0"><span class="sr-only">{{ __('document.filetype') }}</span></flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'documents.title'"
                        :direction="$sortDirection"
                        wire:click="sort('documents.title')"
                    >
                        {{ __('admin.title') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'doctype_de'"
                        :direction="$sortDirection"
                        wire:click="sort('doctype_de')"
                    >
                        {{ __('documents.documentType') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'semester_de'"
                        :direction="$sortDirection"
                        wire:click="sort('semester_de')"
                    >
                        {{ __('documents.semester') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'documents.downloads'"
                        :direction="$sortDirection"
                        wire:click="sort('documents.downloads')"
                    >
                        {{ __('documents.downloads') }}
                    </flux:table.column>
                    <flux:table.column
                        sortable
                        :sorted="$sortBy === 'ratings_avg_rating'"
                        :direction="$sortDirection"
                        wire:click="sort('ratings_avg_rating')"
                        class="w-[14rem]"
                    >
                        {{ __('documents.rating') }}
                    </flux:table.column>
                    <flux:table.column><span class="sr-only">{{ __('admin.option') }}</span></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($documents as $doc)
                        <flux:table.row>
                            <flux:table.cell>
                                @if($doc->mimetype === "application/pdf")
                                    <span title="PDF"><flux:icon name="file-text" /></span>
                                    <span class="sr-only">PDF</span>
                                @elseif($doc->mimetype === "image/jpeg")
                                    <span title="JPEG"><flux:icon name="file-image" /></span>
                                    <span class="sr-only">JPEG</span>
                                @elseif($doc->mimetype === "image/png")
                                    <span title="PNG"><flux:icon name="file-image" /></span>
                                    <span class="sr-only">PNG</span>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @if($doc->approved)
                                    <flux:link wire:navigate href="{{ route('documents.view', ['id' => $doc->id]) }}">{{ $doc->title }}</flux:link>
                                @else
                                    <span class="cursor-default border-b border-dotted" title="{{ __('documents.fileNotApproved') }}">{{ $doc->title }}</span>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $doc->doctype_en }}
                                @else
                                    {{ $doc->doctype_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $doc->semester_en }}
                                @else
                                    {{ $doc->semester_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>{{ $doc->downloads }}</flux:table.cell>
                            <flux:table.cell>
                                <div class="flex items-center">
                                    <div class="-mt-1 text-(--color-accent-content)">
                                        @if($doc->ratings_avg_rating >= 4.5)
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                        @elseif($doc->ratings_avg_rating >= 3.5)
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                        @elseif($doc->ratings_avg_rating >= 2.5)
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                        @elseif($doc->ratings_avg_rating >= 1.5)
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                        @elseif($doc->ratings_avg_rating >= 0.5)
                                            <flux:icon name="star" variant="solid" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                        @else
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                            <flux:icon name="star" class="inline-block size-5" />
                                        @endif
                                    </div>
                                    <flux:badge color="zinc" class="ml-2">{{ $doc->ratings_count }}</flux:badge>
                                </div>
                            </flux:table.cell>
                            <flux:table.cell class="flex justify-end gap-2">
                                @if($doc->approved)
                                    <flux:button
                                        variant="primary"
                                        size="sm"
                                        icon="eye"
                                        wire:navigate
                                        href="{{ route('documents.view', ['id' => $doc->id]) }}"
                                    >
                                        {{ __('common.view') }}
                                    </flux:button>
                                @endif
                                @can('admin')
                                    <flux:dropdown>
                                        <flux:button size="sm" icon="ellipsis-vertical" title="{{ __('common.options')" />
                                        <flux:menu>
                                            <flux:menu.item
                                                wire:navigate
                                                href="{{ route('documents.edit', ['id' => $doc->id]) }}"
                                                icon="pencil"
                                                title="{{ __('common.edit') }}"
                                            >
                                                {{ __('common.edit') }}
                                            </flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                @endcan
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <div class="pagination">
                <flux:pagination :paginator="$documents" />
            </div>
        @else
            <flux:callout variant="warning" icon="circle-alert" heading="{{ __('documents.noDocuments') }}" />
        @endif
    </div>
</div>
