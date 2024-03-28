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
{{--            <div class="flex mt-8">--}}
{{--                <div class="w-1/2 mr-4">--}}
{{--                    @if(auth()->user()->need->type == 'buyer')--}}
{{--                        <x-label for="purchase_email1" value="{{ __('Purchase Email') }}" required="true"/>--}}
{{--                        <x-input type="email" id="purchase_email1" name="purchase_email1"--}}
{{--                                 wire:model.blur="form3.purchase_email1"--}}
{{--                                 class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>--}}
{{--                        <div>--}}
{{--                            @error('form3.purchase_email1') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                    @else--}}
{{--                        <x-label for="sales_email1" value="{{ __('Sales Email') }}" required="true"/>--}}
{{--                        <x-input type="email" id="sales_email1" name="sales_email1" wire:model.blur="form3.sales_email1"--}}
{{--                                 class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>--}}
{{--                        <div>--}}
{{--                            @error('form3.sales_email1') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--                <div class="w-1/2">--}}
{{--                    @if(auth()->user()->need->type == 'buyer')--}}
{{--                        <x-label for="purchase_email2" value="{{ __('Alternative Purchase Email ') }}"/>--}}
{{--                        <x-input type="email" id="purchase_email2" name="purchase_email2"--}}
{{--                                 wire:model.blur="form3.purchase_email2"--}}
{{--                                 class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>--}}
{{--                        <div>--}}
{{--                            @error('form3.purchase_email2') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                    @else--}}
{{--                        <x-label for="sales_email2" value="{{ __('Alternative Sales Email ') }}"/>--}}
{{--                        <x-input type="email" id="sales_email2" name="sales_email2" wire:model.blur="form3.sales_email2"--}}
{{--                                 class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>--}}
{{--                        <div>--}}
{{--                            @error('form3.sales_email2') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="flex mt-6">--}}
{{--                <div class="w-1/2 mr-4">--}}
{{--                    <x-label for="whatsapp1" value="{{ __('Whatsapp') }}"--}}
{{--                             :required="auth()->user()->need->type == 'seller'"/>--}}
{{--                    <x-input id="whatsapp1" name="whatsapp1" wire:model.blur="form3.whatsapp1" class="block mt-1 w-full"--}}
{{--                             wire:change.debounce.500ms="storeField"/>--}}
{{--                    <div>--}}
{{--                        @error('form3.whatsapp1') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="w-1/2">--}}
{{--                    <x-label for="whatsapp2" value="{{ __('Alternative Whatsapp') }}"/>--}}
{{--                    <x-input id="whatsapp2" name="whatsapp2" wire:model.blur="form3.whatsapp2" class="block mt-1 w-full"--}}
{{--                             wire:change.debounce.500ms="storeField"/>--}}
{{--                    <div>--}}
{{--                        @error('form3.whatsapp2') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="flex mt-6">--}}
{{--                <div class="w-1/2 mr-4">--}}
{{--                    <x-label for="phone1" value="{{ __('Phone') }}" required="true"/>--}}
{{--                    <x-input id="phone1" name="phone1" wire:model.blur="form3.phone1" class="block mt-1 w-full"--}}
{{--                             wire:change.debounce.500ms="storeField"/>--}}
{{--                    <div>--}}
{{--                        @error('form3.phone1') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="w-1/2">--}}
{{--                    <x-label for="phone2" value="{{ __('Alternative Phone') }}"/>--}}
{{--                    <x-input id="phone2" name="phone2" wire:model.blur="form3.phone2" class="block mt-1 w-full"--}}
{{--                             wire:change.debounce.500ms="storeField"/>--}}
{{--                    <div>--}}
{{--                        @error('form3.phone2') <span class="text-red-500">{{ $message }}</span> @enderror--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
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
