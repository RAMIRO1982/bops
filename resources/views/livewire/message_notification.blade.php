<div>
    <x-button class="!px-3">
        <a class="flex flex-row justify-center items-center relative"
           href="{{ route('chat.index') }}">
            @if($unreadMessages > 0)
                <div class="absolute -top-1.5 -left-2 h-3 w-3 rounded-full ring-2 ring-red-500 bg-red-600">
                    <div class="absolute -mt-[1.5px] ml-[-2px] text-center w-4">{{ ($unreadMessages > 99) ? 99 : $unreadMessages }}</div>
                </div>
            @endif
            <div class="inline-block mr-1" wire:poll.visible>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6" viewBox="0 0 24 24" fill="none">
                    <path d="M8 10H8.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 10H12.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 10H16.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21 13V7C21 5.11438 21 4.17157 20.4142 3.58579C19.8284 3 18.8856 3 17 3H7C5.11438 3 4.17157 3 3.58579 3.58579C3 4.17157 3 5.11438 3 7V13C3 14.8856 3 15.8284 3.58579 16.4142C4.17157 17 5.11438 17 7 17H7.5C7.77614 17 8 17.2239 8 17.5V20V20.1499C8 20.5037 8.40137 20.7081 8.6875 20.5L13.0956 17.2941C13.3584 17.103 13.675 17 14 17H17C18.8856 17 19.8284 17 20.4142 16.4142C21 15.8284 21 14.8856 21 13Z" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>{{ __('Messages') }}</div>
        </a>
    </x-button>
</div>
