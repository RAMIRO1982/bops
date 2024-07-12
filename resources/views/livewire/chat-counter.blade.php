<div wire:poll.visible.10s>
    @if($unreadMessages > 0)
        <div class="absolute -top-1.5 -left-2 h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
            <div class="absolute text-center w-4">{{ ($unreadMessages > 99) ? 99 : $unreadMessages }}</div>
        </div>
    @endif
</div>
