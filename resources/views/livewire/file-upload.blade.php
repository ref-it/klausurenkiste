<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl">{{ __('documents.fileUpload') }}</flux:heading>

    <div class="grid md:grid-cols-2 gap-6">
        <flux:field class="col-span-full">
            <div class="flex items-center">
                <flux:label>{{ __('admin.title') }}</flux:label>
                <flux:tooltip class="ml-1 -mt-[.4rem]">
                    <flux:button icon="info" size="xs" variant="subtle" />
                    <flux:tooltip.content class="max-w-[20rem] space-y-2">
                        <p>{{ __('documents.titleInfo') }}</p>
                    </flux:tooltip.content>
                </flux:tooltip>
            </div>
            <flux:input type="text" wire:model="title" />
            <flux:error name="title" />
        </flux:field>
        <div class="grid sm:grid-cols-[2fr_1fr] gap-6">
            <flux:field>
                <flux:legend>{{ __('documents.module') }}</flux:legend>
                <flux:select
                    variant="listbox"
                    searchable
                    wire:model="module"
                >
                    @foreach($modules as $module)
                        <flux:select.option value="{{ $module->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $module->title }} ({{ $module->faculty_en }})
                            @else
                                {{ $module->title }} ({{ $module->faculty_de }})
                            @endif
                        </flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="module" />
            </flux:field>
            <flux:field>
                <flux:legend>{{ __('documents.semester') }}</flux:legend>
                <flux:select
                    variant="listbox"
                    searchable
                    wire:model="semester"
                >
                    @foreach($semesters as $semester)
                        <flux:select.option value="{{ $semester->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $semester->title_en }}
                            @else
                                {{ $semester->title_de }}
                            @endif
                        </flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="semester" />
            </flux:field>
        </div>
        <div class="grid sm:grid-cols-[2fr_1fr] gap-6">
            <flux:field>
                <flux:legend>{{ __('documents.documentType') }}</flux:legend>
                <flux:select
                    variant="listbox"
                    searchable
                    wire:model="documentType"
                    wire:change="updateCredits"
                >
                    @foreach($doctypes as $doctype)
                        <flux:select.option value="{{ $doctype->id }}">
                            @if(app()->getLocale() === "en")
                                {{ $doctype->title_en }}
                            @else
                                {{ $doctype->title_de }}
                            @endif
                        </flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="documentType" />
            </flux:field>

            <flux:field>
                <div class="flex items-center">
                    <flux:label>{{ __('documents.creditSuggestion') }}</flux:label>
                    <flux:tooltip class="ml-1 -mt-[.4rem]">
                        <flux:button icon="info" size="xs" variant="subtle" />
                        <flux:tooltip.content class="max-w-[20rem] space-y-2">
                            <p>{{ __('documents.creditSuggestionInfo1') }}</p>
                            <p>{{ __('documents.creditSuggestionInfo2') }}</p>
                            <p>{{ __('documents.creditSuggestionInfo3') }}</p>
                        </flux:tooltip.content>
                    </flux:tooltip>
                </div>
                <flux:input type="number" min="0" wire:model="credits" />
                <flux:error name="credits" />
            </flux:field>
        </div>

        <flux:field>
            <flux:label>{{ __('admin.description') }}</flux:label>
            <flux:editor toolbar="bold italic underline strike | subscript superscript | bullet ordered" wire:model="description" />
            <flux:error name="description" />
        </flux:field>

        <div>
            <flux:file-upload wire:model="file" label="{{ __('documents.file') }}">
                <flux:file-upload.dropzone
                    heading="{{ __('common.dropFilesHeading') }}"
                    text="{{ __('common.dropFilesTextPdfPhoto') }}"
                    with-progress
                    class="{{ $file ? 'h-[10.6rem]' : 'h-[15.15rem]' }}"
                />
            </flux:file-upload>

            @if($file)
                <div class="mt-3 flex flex-col gap-2">
                    <flux:file-item
                        :heading="$file->getClientOriginalName()"
                        :size="$file->getSize()"
                    >
                        <x-slot name="actions">
                            <flux:file-item.remove wire:click="removeFile" aria-label="{{ 'Remove file: ' . $file->getClientOriginalName() }}" />
                        </x-slot>
                    </flux:file-item>
                </div>
            @endif
        </div>
        <div class="col-span-full">
            <flux:field variant="inline">
                <flux:checkbox wire:model="terms" />
                <flux:label>{{ __('documents.uploadConfirmation') }}</flux:label>
                <flux:error name="terms" />
            </flux:field>
        </div>
    </div>

    <div class="flex justify-end gap-2">
        <flux:button icon="ban" wire:navigate href="{{ url()->previous() }}">{{ __('common.cancel') }}</flux:button>
        <flux:button variant="primary" icon="upload" wire:click="save">{{ __('common.upload') }}</flux:button>
    </div>
</div>
