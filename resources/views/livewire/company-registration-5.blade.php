<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            @if($reminder)
                <div class="font-bold">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('Make your searches more efficient!') }}
                    @else
                        {{ __('Increase your sales opportunities!') }}
                    @endif
                </div>
                <div class="text-xs text-[#336699] -mt-1">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('A little more information will allow us to provide more relevant data and connections.') }}
                    @else
                        {{ __('A little more information will allow you to stand out and be contacted easily.') }}
                    @endif
                    {{ __('It will only take you a few minutes.') }}
                </div>
            @else
                {{ __('Documentation and administrative information') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if($reminder)
                <div class="text-lg font-bold text-[#336699] mb-5 flex flex-row items-center space-x-1">
                    <svg fill="#1e3a8a" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path>
                        </g>
                    </svg>
                    <div>{{ __('Documentation and administrative information') }}</div>
                </div>
            @endif
            <div class="md:flex">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="certifications" value="{{ __('Certifications') }}"
                             :required="auth()->user()->need->type == 'seller'"/>
                    <x-livewire-combobox-multiple :options="$certifications" :selected="$form5->certifications"
                                                  name="certifications" tags="true"/>
                    <div>
                        @error('form5.certifications') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2 mt-6 md:mt-0">
                    <x-label for="sales" value="{{ __('Last year sales (USD)') }}"/>
                    <x-input id="sales" name="sales" wire:model="form5.sales"
                             class="block mt-1 w-full" type="number" />
                    <div>
                        @error('form5.sales') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-4 md:mt-8">
                <div class="w-1/2 mr-4">
                    <x-label for="employees" value="{{ __('Number of employees') }}"/>
                    <x-input id="employees" name="employees" wire:model="form5.employees"
                             class="block mt-1 w-full" type="number" />
                    <div>
                        @error('form5.employees') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-4 md:mt-0">
                    <x-label for="payments" value="{{ __('Payment Method to Suppliers') }}"/>
                    <x-livewire-combobox-multiple :options="$payments" :selected="$form5->payments" name="payments"/>
                    <div>
                        @error('form5.payments') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6 mr-4">
                <div class="w-1/2">
                    <x-label for="public" value="{{ __('Company type') }}"/>
                    <x-combo id="public" name="public" wire:model="form5.public"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                             >
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        <option value="1">{{ __('Public') }}</option>
                        <option value="0">{{ __('Private') }}</option>
                    </x-combo>
                    <div>
                        @error('form5.public') <span class="text-red-500">{{ $message }}</span> @enderror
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
                <div wire:loading wire:target="save" class="ml-1">
                    <x-icons.spinner width="4" height="4"/>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
