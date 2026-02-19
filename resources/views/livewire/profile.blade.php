<div class="p-6 sm:px-8 space-y-8">
    <flux:heading size="xl" class="flex gap-3">
        <span>{{ __('profile.hello', ['firstname' => auth()->user()->firstname]) }}</span>
        <span>👋</span>
    </flux:heading>

    @can('student', auth()->user())
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @endcan
        <a wire:navigate href="{{ route('documents.my') }}">
            <flux:card class="px-5 pt-3 pb-4 hover:ring-2 hover:ring-(--color-accent-content) transition ease-in-out">
                <div class="flex">
                    <flux:heading size="lg">{{ __('profile.uploadedDocuments') }}</flux:heading>
                    <flux:icon name="arrow-up-right" class="ml-auto text-zinc-400 dark:text-zinc-500 -mr-2 -mt-[2px]" />
                </div>
                <flux:text class="mt-2 text-4xl text-(--color-accent-content) font-semibold">{{ $documentsCount }}</flux:text>
            </flux:card>
        </a>
        @can('student', auth()->user())
            <a wire:navigate href="{{ route('documents.unlocked') }}">
                <flux:card class="px-5 pt-3 pb-4 hover:ring-2 hover:ring-(--color-accent-content) transition ease-in-out">
                    <div class="flex">
                        <flux:heading size="lg">{{ __('profile.unlockedDocuments') }}</flux:heading>
                        <flux:icon name="arrow-up-right" class="ml-auto text-zinc-400 dark:text-zinc-500 -mr-2 -mt-[2px]" />
                    </div>
                    <flux:text class="mt-2 text-4xl text-(--color-accent-content) font-semibold">{{ $unlockedDocumentsCount }}</flux:text>
                </flux:card>
            </a>
        @endcan
        <flux:card class="px-5 pt-3 pb-4">
            <flux:heading size="lg">{{ __('profile.credits') }}</flux:heading>
            <flux:text class="mt-2 text-4xl text-(--color-accent-content) font-semibold">{{ $user->credits }}</flux:text>
        </flux:card>
        <flux:card class="px-5 pt-3 pb-4">
            <flux:heading size="lg">{{ __('profile.averageRating') }}</flux:heading>
            <flux:text class="mt-2 text-4xl text-(--color-accent-content) font-semibold">
                @if($averageRating >= 4.5)
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                @elseif($averageRating >= 3.5)
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                @elseif($averageRating >= 2.5)
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                @elseif($averageRating >= 1.5)
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                @elseif($averageRating >= 0.5)
                    <flux:icon name="star" variant="solid" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                @else
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                    <flux:icon name="star" class="inline-block size-8 -mt-2" />
                @endif
            </flux:text>
        </flux:card>
    </div>

    <flux:card class="px-5 pt-3 pb-4 -mt-2">
        <flux:heading class="text-xl font-semibold">{{ __('profile.visibility') }}</flux:heading>
        <div class="mt-2 flex items-center">
            <flux:text class="text-base text-zinc-800 dark:text-zinc-200">{{ __('profile.visibilityText') }}</flux:text>
            <div class="ml-auto"><flux:switch wire:model.live="visibility" wire:change="setVisibility" /></div>
        </div>
    </flux:heading>
    
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 -mt-2">
        <flux:card class="px-5 pt-3 pb-4 sm:col-span-2">
            <flux:heading class="text-xl font-semibold">{{ __('profile.howDoesItWork') }}</flux:heading>
            <flux:text class="mt-2 text-base text-zinc-800 dark:text-zinc-200">{{ __('profile.howDoesItWorkText1', ['appName' => config('app.name')]) }}</flux:text>
            <flux:text class="mt-2 text-base text-zinc-800 dark:text-zinc-200">{{ __('profile.howDoesItWorkText2') }}</flux:text>
            <flux:text class="mt-2 text-base text-zinc-800 dark:text-zinc-200">{{ __('profile.howDoesItWorkText3') }}</flux:text>
        </flux:card>
        <flux:card class="px-5 pt-3 pb-4">
            <flux:heading class="text-xl font-semibold">{{ __('profile.moduleMissing') }}</flux:heading>
            <flux:text class="mt-2 text-base text-zinc-800 dark:text-zinc-200">{{ __('profile.moduleMissingText') }}</flux:text>
            <flux:button
                variant="primary"
                size="sm"
                icon="mail"
                class="mt-3"
                href="mailto:{{ config('app.contact_admin') }}"
            >
                {{ config('app.contact_admin') }}
            </flux:button>
        </flux:card>
    </div>
</div>
