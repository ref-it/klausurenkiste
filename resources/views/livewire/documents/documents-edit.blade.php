<div class="p-6 sm:px-8">
    <flux:heading size="xl">{{ __('admin.editDocument') }}</flux:heading>

    <flux:callout class="mt-6" icon="info" heading="{{ $hasPendingChange ? __('documents.editingPendingChange') : __('documents.changesNeedReview') }}" />

    <div class="grid md:grid-cols-2 gap-6 mt-8">
        <flux:card class="px-4 pt-2 pb-3">
            <flux:field>
                <flux:label>{{ __('documents.submittedBy') }}</flux:label>
                <div class="block w-full">
                    <flux:link
                        href="mailto:{{ $user->email }}"
                        title="{{ __('documents.sendEmailTo', ['firstname' => $user->firstname, 'lastname' => $user->lastname]) }}"
                    >
                        {{ $user->firstname }} {{ $user->lastname }}
                    </flux:link>
                </div>
            </flux:field>
        </flux:card>

        <div class="grid grid-cols-2 gap-6">
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.submittedOn') }}</flux:label>
                    <div class="block w-full">
                        {{ \Carbon\Carbon::parse($created_at)->format('Y-m-d h:i') }}
                    </div>
                </flux:field>
            </flux:card>
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.updatedAt') }}</flux:label>
                    <div class="block w-full">
                        {{ \Carbon\Carbon::parse($updated_at)->format('Y-m-d h:i') }}
                    </div>
                </flux:field>
            </flux:card>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mt-8">
        <div class="flex flex-col gap-6">
            <flux:field class="col-span-full">
                <flux:legend>{{ __('admin.title') }}</flux:legend>
                <flux:input wire:model="title" />
                <flux:error name="title" />
            </flux:field>

            <flux:field>
                <flux:legend>{{ __('documents.module') }}</flux:legend>
                <flux:select variant="listbox" searchable wire:model="module">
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
                <flux:select variant="listbox" searchable wire:model="semester">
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

            <flux:field>
                <flux:legend>{{ __('documents.documentType') }}</flux:legend>
                <flux:select variant="listbox" searchable wire:model="documentType">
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
        </div>

        <flux:field>
            <flux:label>{{ __('admin.description') }}</flux:label>
            <flux:editor toolbar="bold italic underline strike | subscript superscript | bullet ordered" wire:model="description" />
            <flux:error name="description" />
        </flux:field>
    </div>

    <div class="flex justify-end gap-2 mt-8">
        <flux:button icon="ban" wire:navigate href="{{ url()->previous() }}">{{ __('common.cancel') }}</flux:button>
        <flux:button variant="primary" icon="save" wire:click="save">{{ __('common.save') }}</flux:button>
    </div>
</div>
