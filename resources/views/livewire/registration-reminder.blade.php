<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Complete your company information') }}
        </x-slot>

        <x-slot name="content">
            {{ __('A little more info will help us customize your experience') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="remindMeLater" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="showRegistrationForm" wire:loading.attr="disabled" autofocus>
                {{ __('Yes, sure!') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
