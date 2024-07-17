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
                <div wire:loading wire:target="save">
                    <svg aria-hidden="true"
                         class="inline w-4 h-4 text-gray-200 animate-spin fill-blue-600 ml-1"
                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"/>
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"/>
                    </svg>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
