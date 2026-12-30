<div class="p-6 sm:px-8 space-y-4">
    <flux:heading size="xl">{{ __('documents.checkDocuments') }}</flux:heading>

    <div>
        <x-navbar-review
            :newDocuments="$newDocumentsCount"
            :editedDocuments="$editedDocumentsCount" 
            :rejectedDocuments="$documents->count()"
        />

        <div class="mb-4 border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden" x-data="{ expanded: false }">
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

        @if(count($documents) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column class="w-8 pr-0"><span class="sr-only">{{ __('document.filetype') }}</span></flux:table.column>
                    <flux:table.column>{{ __('admin.title') }}</flux:table.column>
                    <flux:table.column>{{ __('documents.module') }}</flux:table.column>
                    <flux:table.column>{{ __('admin.faculty') }}</flux:table.column>
                    <flux:table.column>{{ __('documents.submittedOn') }}</flux:table.column>
                    <flux:table.column><span class="sr-only">{{ __('admin.options') }}</span></flux:table.column>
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
                                <flux:link wire:navigate href="{{ route('documents.check', ['id' => $doc->id]) }}">{{ $doc->title }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>{{ $doc->module }}</flux:table.cell>
                            <flux:table.cell>
                                @if(app()->getLocale() === "en")
                                    {{ $doc->faculty_en }}
                                @else
                                    {{ $doc->faculty_de }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>{{ \Carbon\Carbon::parse($doc->created_at)->format('Y-m-d h:i') }}</flux:table.cell>
                            <flux:table.cell class="flex justify-end gap-2">
                                <flux:dropdown>
                                    <flux:button size="sm" icon="ellipsis-vertical" title="{{ __('common.options') }}" />
                                    <flux:menu>
                                        <flux:menu.item
                                            icon="eye"
                                            wire:navigate
                                            href="{{ route('documents.check', ['id' => $doc->id]) }}"
                                        >
                                            {{ __('common.view') }}
                                        </flux:menu.item>

                                        @can('admin')
                                            <flux:menu.item
                                                variant="danger"
                                                icon="trash-2"
                                            >
                                                {{ __('common.delete') }}
                                            </flux:menu.item>
                                        @endcan
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <div class="pagination">
                <flux:pagination :paginator="$documents" />
            </div>
        @else
            <flux:callout variant="info" icon="info" heading="{{ __('admin.noMatchingDocuments') }}" />
        @endif
    </div>
</div>
