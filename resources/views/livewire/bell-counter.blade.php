<div wire:poll.visible.10s>
    @if($unreadNotifications > 0)
        <div class="absolute md:-top-1 right-0.5 md:right-1 block h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
            <div class="text-white text-xs absolute font-bold text-center w-4">{{ ($unreadNotifications > 99) ? 99 : $unreadNotifications }}</div>
        </div>
    @endif
</div>
