<x-secondary-button type="button" x-on:click="show = false; $dispatch('remind-me-later')" wire:loading.attr="disabled">
    {{ __('Remind me later') }}
</x-secondary-button>

<x-button type="submit" class="ml-4" wire:click="save" wire:loading.attr="disabled" x-on:click="loading = true">
    {{ __('Next') }}
</x-button>
