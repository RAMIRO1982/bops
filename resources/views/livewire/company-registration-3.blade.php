<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">{{ __('Location and Contact') }}</x-slot>

        <x-slot name="content">
            <div class="flex">
                <div class="w-full">
                    <x-label for="address" value="{{ __('Address') }}"/>
                    <x-input id="address" name="address" wire:model.blur="form3.address" class="block mt-1 w-full"
                             wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form3.address') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6 mb-3">
                <div class="w-1/2 mr-4">
                    <x-label for="locations" value="{{ __('Location') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$locations" :selected="$form3->locations" name="locations"/>
                    <div>
                        @error('form3.locations') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="coverages" value="{{ __('Coverage') }}"
                             :required="auth()->user()->need->type == 'seller'"/>
                    <x-livewire-combobox-multiple :options="$coverages" :selected="$form3->coverages" name="coverages"/>
                    <div>
                        @error('form3.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Next') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
