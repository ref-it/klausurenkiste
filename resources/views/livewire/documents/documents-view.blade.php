<div class="p-6 sm:px-8 space-y-6">
    <flux:heading size="xl">{{ $document->title }}</flux:heading>

    <div class="grid md:grid-cols-[2fr_1fr] gap-6 mt-2">
        <div class="grid md:grid-cols-2 gap-6">
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.module') }}</flux:label>
                    <span class="block">
                        <flux:link wire:navigate href="{{ route('modules.documents', ['id' => $document->module_id]) }}">{{ $document->module }}</flux:link>
                    </span>
                </flux:field>
            </flux:card>
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.faculty') }}</flux:label>
                    @if(app()->getLocale() === "en")
                        <span class="block">{{ $document->faculty_en }}</span>
                    @else
                        <span class="block">{{ $document->faculty_de }}</span>
                    @endif
                </flux:field>
            </flux:card>
        </div>
        <flux:card class="px-4 pt-2 pb-3">
            <flux:field>
                <flux:label>{{ __('documents.documentType') }}</flux:label>
                @if(app()->getLocale() === "en")
                    <span class="block">{{ $document->doctype_en }}</span>
                @else
                    <span class="block">{{ $document->doctype_de }}</span>
                @endif
            </flux:field>
        </flux:card>
    </div>

    <div class="grid md:grid-cols-[2fr_1fr] gap-6">
        <div class="flex flex-col gap-6">
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('admin.description') }}</flux:label>
                    <div class="text">
                        {!! $document->description !!}
                    </div>
                </flux:field>
            </flux:card>
        </div>
        <div class="flex flex-col gap-6">
            @if($user)
                <flux:card class="px-4 pt-2 pb-3">
                    <flux:field>
                        <flux:label>{{ __('documents.submittedBy') }}</flux:label>
                        <span class="block">
                            {{ $user->name }}
                        </span>
                    </flux:field>
                </flux:card>
            @endif

            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.submittedOn') }}</flux:label>
                    <span class="block">
                        {{ \Carbon\Carbon::parse($document->created_at)->format('Y-m-d h:i') }}
                    </span>
                </flux:field>
            </flux:card>
                
            <flux:card class="px-4 pt-2 pb-3">
                <flux:field>
                    <flux:label>{{ __('documents.rating') }}</flux:label>
                    <div class="flex">
                        <div class="flex-1 text-(--color-accent-content) items-center pr-4">
                            @if($document->ratings_avg_rating >= 4.5)
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                            @elseif($document->ratings_avg_rating >= 3.5)
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                            @elseif($document->ratings_avg_rating >= 2.5)
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                            @elseif($document->ratings_avg_rating >= 1.5)
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                            @elseif($document->ratings_avg_rating >= 0.5)
                                <flux:icon name="star" variant="solid" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                            @else
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                                <flux:icon name="star" class="inline-block size-6" />
                            @endif
                        </div>
                        <div class="flex items-center">
                            <flux:badge color="{{ config('app.color_accent') }}">{{ $document->ratings_count }}</flux:badge>
                        </div>
                    </div>
                </flux:field>
            </flux:card>
            @if($unlocked && !$hasRated && $document->user !== auth()->user()->id)
                <flux:card class="px-4 pt-2 pb-3">
                    <flux:field>
                        <flux:label>{{ __('documents.rate') }}</flux:label>
                        <flux:slider min="1" max="5" wire:model="rating" class="mt-3">
                            @foreach(range(1, 5) as $i)
                                <flux:slider.tick :value="$i">{{ $i }}</flux:slider.tick>
                            @endforeach
                        </flux:slider>
                        <div class="flex justify-end mt-6">
                            <flux:button icon="star" wire:click="sendRating">{{ __('documents.sendRating') }}</flux:button>
                        </div>
                    </flux:field>
                </flux:card>
            @endif
            @if($unlocked || $document->user === auth()->user()->id)
                <flux:button variant="primary" icon="download" wire:click="downloadDocument">{{ __('documents.download') }}</flux:button>
            @else
                @if(auth()->user()->credits >= $document->credits)
                    <flux:button variant="primary" icon="lock-open" wire:click="unlockDocument">{{ __('documents.unlock') }} ({{ $document->credits }} {{ trans_choice('documents.points', $document->credits) }})</flux:button>
                @else
                    <flux:callout variant="warning" icon="circle-alert" heading="{{ __('documents.notEnoughCredits') }}" />
                @endif
            @endif
        </div>
    </div>
</div>
