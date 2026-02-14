<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl">{{ __('admin.addModule') }}</flux:heading>

    <div class="space-y-6">
        <flux:field>
            <flux:legend>{{ __('admin.title') }}</flux:legend>
            <flux:input type="text" wire:model.live="title" />
            <flux:error name="title" />
        </flux:field>
        <flux:field>
            <flux:legend>{{ __('admin.faculty') }}</flux:legend>
            <flux:select
                variant="listbox"
                searchable
                placeholder="{{ __('admin.selectFaculty') }}"
                wire:model="faculty"
            >
                @foreach($faculties as $faculty)
                    <flux:select.option value="{{ $faculty->id }}">
                        @if(app()->getLocale() === "en")
                            {{ $faculty->title_en }}
                        @else
                            {{ $faculty->title_de }}
                        @endif
                    </flux:select.option>
                @endforeach
            </flux:select>
            <flux:error name="faculty" />
        </flux:field>
    </div>

    <div class="flex gap-2 justify-end">
        <flux:button icon="ban" wire:navigate href="{{ route('admin.faculties') }}">{{ __('common.cancel') }}</flux:button>
        <flux:button variant="primary" icon="plus" wire:click="save">{{ __('common.add') }}</flux:button>
    </div>
</div>
