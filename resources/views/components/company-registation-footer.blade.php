<x-secondary-button x-on:click="show = false; $dispatch('remind-me-later')" wire:loading.attr="disabled">
    {{ __('Remind me later') }}
</x-secondary-button>

<x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
    {{ __('Next') }}
    <div wire:loading wire:target="save" class="ml-1">
        <x-icons.spinner width="4" height="4"/>
    </div>
</x-button>
