<flux:modal wire:model.self="showConfirmationModal" class="space-y-6" :closable="false">
    @if(isset($confirmedCompany))
        <div>
            <flux:heading size="xl">{{ $confirmedCompany->name }}</flux:heading>
            <flux:subheading>{{ $confirmedCompany->description }}</flux:subheading>
        </div>
    @endif
    <flux:heading>{{ __('Is this the company you want to recommend?') }}</flux:heading>

    <div class="flex justify-end space-x-2">
        <x-button type="button" x-on:click="$wire.showConfirmationModal = false">{{ __('Yes') }}</x-button>
        <x-secondary-button type="button"
                            x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); $wire.showConfirmationModal = false">{{ __('No') }}</x-secondary-button>
    </div>
</flux:modal>
