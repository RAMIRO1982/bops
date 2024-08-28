<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Edit') }} {{ __('supplier request') }}</p>
                <x-icons.user.plus/>
            </div>
        </x-slot>

        <x-slot name="content">
            @if($showModal)
                @include('livewire.supplier_request.form')
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send request') }}
                <div wire:loading wire:target="save">
                    <x-icons.spinner width="4" height="4"/>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
