<div>
    @if($showReminder)
        <x-dialog-modal wire:model.live="showReminder">
            <x-slot name="title">
                {{ __('Complete your company information') }}
            </x-slot>

            <x-slot name="content">
                <div class="text-blue-900">{{ __('A little more info will help us customize your experience') }}</div>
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
    @if($activeForm === 1)
        @livewire('company-registration1')
    @endif
    @if($activeForm === 2)
        @livewire('company-registration2')
    @endif
    @if($activeForm === 3)
        @livewire('company-registration3')
    @endif
    @if($activeForm === 4)
        @livewire('company-registration4')
    @endif
    @if($activeForm === 5)
        @livewire('company-registration5')
    @endif
    @if($activeForm === 6)
        @livewire('company-registration6')
    @endif
</div>
