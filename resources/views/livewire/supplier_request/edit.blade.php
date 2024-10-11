<div>
    <x-dialog-modal wire:model.live="showModal" maxWidth="4xl">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <flux:heading size="lg" class="!text-[#336699]">{{ __('Edit') }} {{ __('supplier request') }}</flux:heading>
                <flux:icon.user-plus class="!text-[#336699]" />
            </div>
        </x-slot>

        <x-slot name="content">
            @if($showModal)
                @include('livewire.supplier_request.form')
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button type="button" x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button type="submit" class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send request') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
