<?php

use function Livewire\Volt\{state, on, computed};

$unreadNotifications = computed(function () {
    return auth()->user()->notifications()->whereNull('read_at')->count();
});

on(["echo-private:App.Models.User." . \Auth::user()->id .",SupplierRequestSuggestedEvent" => '$refresh']);

?>

<div>
    @if($this->unreadNotifications > 0)
        <div class="absolute top-0.5 right-3 block h-4 w-4 rounded-full ring-2 ring-red-500 bg-red-600">
            <div class="text-white text-xs absolute font-bold text-center w-4">{{ ($this->unreadNotifications > 99) ? 99 : $this->unreadNotifications }}</div>
        </div>
    @endif
</div>
