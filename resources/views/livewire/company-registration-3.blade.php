<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Location and Contact') }}
        </x-slot>

        <x-slot name="content">
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="locations" value="{{ __('Location') }}" required="true"/>
                    @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                        'options' => $locations,
                        'selected' => $form3->locations,
                        'name' => 'locations'
                    ])
                    <div>
                        @error('form2.locations') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="street" value="{{ __('Street') }}"/>
                    <x-input id="street" name="street" wire:model.blur="form2.street" class="block mt-1 w-full"
                             wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form2.street') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="type_clients" value="{{ __('Type of Clients') }}" required="true"/>
                    <x-combo id="type_clients" name="type_clients" wire:model.blur="form2.type_clients"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                             wire:change.debounce.500ms="storeField">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        <option value="B2C">B2C</option>
                        <option value="B2B">B2B</option>
                        <option value="B2B+B2C">B2B+B2C</option>
                    </x-combo>
                    <div>
                        @error('form2.type_clients') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="foundation_year" value="{{ __('Foundation Year') }}"/>
                    <x-input id="foundation_year" name="foundation_year" wire:model.blur="form2.foundation_year"
                             class="block mt-1 w-full" type="number" wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form2.foundation_year') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">

                </div>
                <div class="w-1/2">
                    
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="tax_id" value="{{ __('Tax ID') }}" required="true"/>
                    <x-input id="tax_id" name="tax_id" wire:model.blur="form2.tax_id" class="block mt-1 w-full"
                             wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form2.tax_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}" required="true"/>
                    <x-textarea id="description" class="block mt-1 w-full" name="description"
                                wire:model.blur="form2.description"
                                rows="4" class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form2.description') <span class="text-red-500">{{ $message }}</span> @enderror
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
