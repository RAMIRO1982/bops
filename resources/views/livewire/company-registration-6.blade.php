<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Business needs') }}
        </x-slot>

        <x-slot name="content">
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="public" value="{{ __('Company type') }}"/>
                    <x-combo id="public" name="public" wire:model.blur="form6.public"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                             wire:change.debounce.500ms="storeField">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        <option value="1">Public</option>
                        <option value="0">Private</option>
                    </x-combo>
                    <div>
                        @error('form6.public') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="sales" value="{{ __('Last year sales (USD)') }}"/>
                    <x-input id="sales" name="sales" wire:model.blur="form6.sales"
                             class="block mt-1 w-full" type="number" wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form6.sales') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="employees" value="{{ __('Number of employees') }}"/>
                    <x-input id="employees" name="employees" wire:model.blur="form6.employees"
                             class="block mt-1 w-full" type="number" wire:change.debounce.500ms="storeField"/>
                    <div>
                        @error('form6.employees') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="certifications" value="{{ __('Certifications') }}"
                             required="true"/>
                    @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                        'options' => $certifications,
                        'selected' => $form6->certifications,
                        'name' => 'certifications'
                    ])
                    <div>
                        @error('form6.certifications') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    <x-label for="payments" value="{{ __('Payment terms') }}"/>
                    @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                        'options' => $payments,
                        'selected' => $form6->payments,
                        'name' => 'payments'
                    ])
                    <div>
                        @error('form6.payments') <span class="text-red-500">{{ $message }}</span> @enderror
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
