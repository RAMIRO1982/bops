<div {{ $attributes->merge(['class' => 'flex items-center text-left']) }}>
    <img src="{{ $post->user->profile_photo_url }}"
         alt="{{ $post->user->full_name }}" class="hidden md:block rounded-full mr-2 w-10 h-10">
    <div>
        <div @class(['flex space-x-4' => isset($company)])>
            <h2 class="font-bold text-sm md:text-base text-gray-800">
                {{ $post->user->full_name }}
                @if(!isset($company) && (!isset($email) || $email))
                    <span class="font-thin text-xs">{{ '<'.$post->user->email.'>' }}</span>
                @endif
            </h2>
            @if(isset($company))
                <livewire:company-rating :$company :static="true" :review="false" :user="$post->user" :wire:key="$post->user_id" />
            @endif
        </div>
        <p class="text-xs text-gray-500">
            <span>{{ $post->user->company->name }}&nbsp;|&nbsp;</span>
            @if(isset($post->user->department))
                <span class="hidden md:inline-block">{{ $post->user->department->name }}&nbsp;|&nbsp;</span>
            @endif
            @if(isset($post->user->position))
                <span class="inline-block">{{ $post->user->position->name }}&nbsp;|&nbsp;</span>
            @endif
            <span class="inline-block">{{ $post->created_at->diffForHumans() }}</span>
        </p>
    </div>
</div>
