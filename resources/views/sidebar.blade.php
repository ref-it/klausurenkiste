<flux:sidebar collapsible="mobile" class="w-[22rem]! p-0! flex flex-col gap-0! h-full grow bg-zinc-100 dark:bg-zinc-800">
    <flux:sidebar.header class="flex h-[4rem] px-6 shrink-0 items-center bg-zinc-100 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700 border-r lg:border-r-0 border-r-zinc-300  dark:border-r-zinc-700 z-10">
        <a wire:navigate href="{{ route('home') }}" class="h-full flex flex-1 items-center justify-start lg:justify-center">
            <span class="text-zinc-800 dark:text-white text-xl font-semibold">{{ config('app.name') }}</span>
        </a>
        <flux:sidebar.collapse class="lg:hidden" />
    </flux:sidebar.header>

    <flux:sidebar.nav class="grow overflow-y-auto border-r border-zinc-200 dark:border-zinc-700 px-6 py-4">
            <flux:sidebar.item
                icon="user"
                wire:navigate
                href="{{ route('profile') }}"
                :current="request()->is('profile*')"
            >
                {{ __('profile.profile') }}
            </flux:sidebar.item>

            @can('student', Auth::user())
                <flux:sidebar.item
                    icon="folder-tree"
                    wire:navigate
                    href="{{ route('modules.index') }}"
                    :current="request()->is('modules*') || ( request()->is('documents*') )"
                >
                    {{ __('documents.modulesAndDocuments') }}
                </flux:sidebar.item>
            @endcan

            <flux:sidebar.item
                icon="file-up"
                wire:navigate
                href="{{ route('file-upload') }}"
            >
                {{ __('documents.fileUpload') }}
            </flux:sidebar.item>

            @can('editor', Auth::user())
                <div class="font-semibold leading-6 text-zinc-600 dark:text-zinc-300 mt-6 mb-2">{{ __('common.editing') }}</div>
                <flux:sidebar.item
                    icon="file-check"
                    wire:navigate
                    href="{{ route('review.new') }}"
                    :current="request()->is('review*')"
                >
                    {{ __('documents.checkDocuments') }}
                </flux:sidebar.item>
            @endcan

            @can('admin', Auth::user())
                <div class="font-semibold leading-6 text-zinc-600 dark:text-zinc-300 mt-6 mb-2">{{ __('admin.administration') }}</div>
                <flux:sidebar.item
                    icon="users"
                    wire:navigate
                    href="{{ route('admin.users') }}"
                >
                    {{ __('admin.users') }}
                </flux:sidebar.item>
                <flux:sidebar.item
                    icon="tags"
                    wire:navigate
                    href="{{ route('admin.doctypes') }}"
                >
                    {{ __('admin.documentTypes') }}
                </flux:sidebar.item>
                <flux:sidebar.item
                    icon="building-2"
                    wire:navigate
                    href="{{ route('admin.faculties') }}"
                    :current="request()->is('admin/faculties*')"
                >
                    {{ __('admin.faculties') }}
                </flux:sidebar.item>
                <flux:sidebar.item
                    icon="notebook-tabs"
                    wire:navigate
                    href="{{ route('admin.modules') }}"
                    :current="request()->is('admin/modules*')"
                >
                    {{ __('admin.modules') }}
                </flux:sidebar.item>
                <flux:sidebar.item
                    icon="calendar-range"
                    wire:navigate
                    href="{{ route('admin.semesters') }}"
                    :current="request()->is('admin/semesters*')"
                >
                    {{ __('admin.semesters') }}
                </flux:sidebar.item>
            @endcan
    </flux:sidebar.nav>
</flux:sidebar>