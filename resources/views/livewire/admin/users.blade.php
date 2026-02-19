<div class="p-6 sm:px-8">
    <flux:heading size="xl">{{ __('admin.users') }}</flux:heading>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>{{ __('admin.lastname') }}</flux:table.column>
            <flux:table.column>{{ __('admin.firstname') }}</flux:table.column>
            <flux:table.column>{{ __('admin.username') }}</flux:table.column>
            <flux:table.column>{{ __('admin.credits') }}</flux:table.column>
            <flux:table.column>{{ __('admin.publicVisibility') }}</flux:table.column>
            <flux:table.column><span class="sr-only">{{ __('admin.option') }}</span></flux:table.column>
        </flux:table.columns>
        @foreach($users as $key => $user)
            <flux:table.row>
                <flux:table.cell>{{ $user->lastname }}</flux:table.cell>
                <flux:table.cell>{{ $user->firstname }}</flux:table.cell>
                <flux:table.cell>{{ $user->username }}</flux:table.cell>
                <flux:table.cell>{{ $user->credits }}</flux:table.cell>
                <flux:table.cell>
                    @if($user->visibility_public)
                        <flux:icon name="check" class="text-green-600 dark:text-green-500" />
                        <span class="sr-only">{{ __('common.yes') }}</span>
                    @else
                        <flux:icon name="x" class="text-red-600 dark:text-red-300" />
                        <span class="sr-only">{{ __('common.no') }}</span>
                    @endif
                </flux:table.cell>
                <flux:table.cell class="flex justify-end">
                    <flux:dropdown>
                        <flux:button size="sm" icon="ellipsis-vertical" title="{{ __('common.options') }}" />
                        <flux:menu>
                            <flux:menu.item
                                wire:navigate
                                href="{{ route('admin.users.edit', ['id' => $user->id]) }}"
                                icon="pencil"
                                title="{{ __('common.edit') }}"
                            >
                                {{ __('common.edit') }}
                            </flux:menu.item>
                            <flux:menu.item
                                variant="danger"
                                icon="eraser"
                                title="{{ __('admin.anonymize') }}"
                                wire:click="anonymizeUser({{ $user->id }})"
                            >
                                {{ __('admin.anonymize') }}
                            </flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </flux:table.cell>
            </flux:table.row>
        @endforeach
    </flux:table>

    <div class="pagination">
        <flux:pagination :paginator="$users" />
    </div>
</div>
