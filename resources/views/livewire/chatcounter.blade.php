<?php

use function Livewire\Volt\{computed, on};

$unreadMessages = computed(function () {
    return auth()->user()->unreadMessages()->count();
});

on(["echo-private:App.Models.User." . \Auth::user()->id .",ChatMessageEvent" => '$refresh']);

?>

<div>
    @if($this->unreadMessages > 0)
        <div class="absolute top-0.5 right-2 block h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
            <div class="text-white text-xs absolute font-bold text-center w-4">{{ ($this->unreadMessages > 99) ? 99 : $this->unreadMessages }}</div>
        </div>
    @endif
</div>
