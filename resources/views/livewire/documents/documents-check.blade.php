<div class="p-6 sm:px-8">
    <flux:heading size="xl">{{ __('admin.checkNewDocument') }}</flux:heading>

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

        @if(!$created_at === $updated_at)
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
        @else
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.submittedOn') }}</flux:label>
                    <div class="block w-full">
                        {{ \Carbon\Carbon::parse($created_at)->format('Y-m-d h:i') }}
                    </div>
                </flux:field>
            </flux:card>
        @endif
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
            </flux:field>
        
            <flux:field>
                <flux:label>{{ __('admin.credits') }}</flux:label>
                <flux:input type="number" min="0" step="any" wire:model="credits" />
                <flux:error name="credits" />
            </flux:field>
        </div>

        <flux:field>
            <flux:label>{{ __('admin.description') }}</flux:label>
            <flux:editor toolbar="bold italic underline strike | subscript superscript | bullet ordered" wire:model="description" />
            <flux:error name="description" />
        </flux:field>

        <flux:field>
            <flux:label>{{ __('admin.document') }}</flux:label>
            <div>
                <flux:button variant="primary" icon="download" wire:click="downloadDocument">{{ __('common.download') }}</flux:button>
            </div>
        </flux:field>
    </div>

    <div class="flex justify-end gap-2 mt-8">
        <flux:button icon="ban" wire:navigate href="{{ route('review.new') }}">{{ __('common.cancel') }}</flux:button>
        <flux:modal.trigger name="reject">
            <flux:button variant="danger" icon="file-x">{{ __('common.reject') }}</flux:button>
        </flux:modal.trigger>
        <flux:button variant="primary" icon="file-check" wire:click="approve">{{ __('admin.approve') }}</flux:button>
    </div>

    <flux:modal name="reject" class="md:w-[25rem]">
        <flux:heading size="lg" class="mb-4">{{ __('common.reject') }}</flux:heading>
        <flux:text>{{ __('admin.rejectQuestion') }}</flux:text>
        <div class="flex justify-end gap-4 mt-8">
            <flux:button icon="ban" x-on:click="$flux.modal('reject').close()">{{ __('common.cancel') }}</flux:button>
            <flux:button variant="primary" icon="file-x" wire:click="reject">{{ __('common.reject') }}</flux:button>
        </div>
    </flux:modal>
</div>
