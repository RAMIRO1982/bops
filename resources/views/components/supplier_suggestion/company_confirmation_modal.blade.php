@props([
    /** @var \null */
    'confirmedCompany'
])

<x-confirmation-modal wire:model.live="showConfirmationModal" {{ $attributes }}>
    <x-slot:title>
        @if(isset($confirmedCompany))
            <div class="text-sm"><span
                    class="text-base font-bold mr-1">{{ $confirmedCompany->name }}:</span>{{ $confirmedCompany->description }}
            </div>
        @endif
    </x-slot:title>
    <x-slot:content>
        <div class="text-center text-base font-bold">{{ __('Is this the company you want to recommend?') }}</div>
    </x-slot:content>
    <x-slot:footer>
        <div class="flex space-x-2">
            <x-button type="button" wire:click="confirmCompany">{{ __('Yes') }}</x-button>
            <x-secondary-button type="button"
                                x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); show = false">{{ __('No') }}</x-secondary-button>
        </div>
    </x-slot:footer>
</x-confirmation-modal>
