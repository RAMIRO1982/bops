<div>
    @if($showModal === true)
        <x-dialog-modal wire:model.live="showModal">
            <x-slot name="title">
                {{ __('Complete your company information') }}
            </x-slot>

            <x-slot name="content">
                {{ __('A little more info will help us customize your experience') }}
            </x-slot>

            <x-slot name="footer">
                <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                    {{ __('Remind me later') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="showRegistrationForm" wire:loading.attr="disabled" autofocus>
                    {{ __('Yes, sure!') }}
                </x-button>
            </x-slot>
        </x-dialog-modal>
    @endif
    @if($showModal === 2)
        @livewire('company-registration2')
    @endif
    @if($showModal === 3)
        @livewire('company-registration3')
    @endif
    @if($showModal === 4)
        @livewire('company-registration4')
    @endif
    @if($showModal === 5)
        @livewire('company-registration5')
    @endif
    @if($showModal === 6)
        @livewire('company-registration6')
    @endif
    @if($showModal === 7)
        @livewire('company-registration7')
    @endif
</div>
