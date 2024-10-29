<div {{ $attributes->merge(['class' => 'p-4 rounded-md shadow-lg space-y-4']) }}>
    <div class="flex justify-between items-start w-full space-x-2">
        <x-user-post-signature :user="$publication->user" :email="false" class="-ml-1" />
        <flux:badge variant="pill" size="sm" icon="clock" color="blue">{{ $publication->created_at->diffForHumans() }}</flux:badge>
    </div>

    <div class="flex flex-row items-center space-x-2 mt-4">
        <flux:badge size="sm" variant="pill" class="hidden md:block">{{ __('Publication') }}</flux:badge>
        <div class="flex flex-row items-end space-x-2">
            <flux:heading class="!font-light">{{ $publication->content }}</flux:heading>
        </div>
    </div>

    @php $parentPublication = $publication->parentPublication; @endphp
    @if(isset($parentPublication))
        <div class="flex flex-col items-start justify-start border rounded-lg px-3 py-2 w-fit space-y-4 cursor-pointer"
             x-on:click="$dispatch('show-publication-modal', {id: {{ $parentPublication->id }}})">
            <div class="flex flex-row items-center justify-start mt-1">
                <img src="{{ $parentPublication->user->profile_photo_url }}"
                     alt="{{ $parentPublication->user->full_name }}" class="hidden md:block rounded-full mr-2 size-8">
                <div>
                    <flux:heading class="!mb-1">{{ $parentPublication->user->full_name }}</flux:heading>
                    <flux:subheading class="text-xs">
                        <span>{{ $parentPublication->user->company->name }}</span>
                        @if(isset($parentPublication->user->department))
                            <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $parentPublication->user->department->name }}</span>
                        @endif
                        @if(isset($parentPublication->user->position))
                            <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $parentPublication->user->position->name }}</span>
                        @endif
                        <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $parentPublication->created_at->diffForHumans() }}</span>
                    </flux:subheading>
                </div>
            </div>
            <div class="ml-10">
                <flux:heading class="!font-light">{{ $parentPublication->content }}</flux:heading>
            </div>
        </div>
    @endif
    @if(isset($footer))
        <div class="flex items-center justify-between mt-5">
            {{  $footer }}
        </div>
    @endif
</div>
