<div {{ $attributes->merge(['class' => 'p-4 rounded-md shadow-lg']) }}>
    <div class="flex justify-between items-start w-full space-x-2">
        <x-user-post-signature :user="$publication->user" :email="false" class="-ml-1" />
        <flux:badge variant="pill" size="sm" icon="clock" color="blue">{{ $publication->created_at->diffForHumans() }}</flux:badge>
    </div>

    <div class="flex flex-row items-center space-x-2 mt-4">
        <flux:badge size="sm" variant="pill">{{ __('Publication') }}</flux:badge>
        <div class="flex flex-row items-end space-x-2">
            <flux:heading>{{ $publication->content }}</flux:heading>
        </div>
    </div>

    @if(isset($footer))
        <div class="flex items-center justify-between mt-5">
            {{  $footer }}
        </div>
    @endif
</div>
