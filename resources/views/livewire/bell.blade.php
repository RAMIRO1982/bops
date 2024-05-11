<div>
    <button class="mt-5 md:mt-0 ml-0 md:ml-4 inline-block relative h-10 w-9" wire:poll.visible x-data="{}"
            wire:click="showNotifications" x-tooltip="{{ __('Active notifications') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 text-gray-700" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadNotifications > 0)
            <span class="absolute top-0 right-1 block h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
                <span
                    class="text-white text-xs absolute font-bold ml-[-8px] text-center w-4">{{ $unreadNotifications }}</span>
            </span>
        @endif
    </button>
</div>
