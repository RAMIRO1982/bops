<div wire:poll.visible.10s>
    @if($unreadNotifications > 0)
        <span class="absolute top-0 right-1 block h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
            <span
                class="text-white text-xs absolute font-bold ml-[-8px] text-center w-4">{{ $unreadNotifications }}</span>
        </span>
    @endif
</div>
