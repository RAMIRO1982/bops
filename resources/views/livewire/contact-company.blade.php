<div class="!ml-0">
    <x-dialog-modal id="contact-company" wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Contact company') }}</p>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none">
                    <path d="M8 10H8.01" stroke="#1e40af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 10H12.01" stroke="#1e40af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 10H16.01" stroke="#1e40af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21 13V7C21 5.11438 21 4.17157 20.4142 3.58579C19.8284 3 18.8856 3 17 3H7C5.11438 3 4.17157 3 3.58579 3.58579C3 4.17157 3 5.11438 3 7V13C3 14.8856 3 15.8284 3.58579 16.4142C4.17157 17 5.11438 17 7 17H7.5C7.77614 17 8 17.2239 8 17.5V20V20.1499C8 20.5037 8.40137 20.7081 8.6875 20.5L13.0956 17.2941C13.3584 17.103 13.675 17 14 17H17C18.8856 17 19.8284 17 20.4142 16.4142C21 15.8284 21 14.8856 21 13Z" stroke="#1e40af" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="md:flex normal-case text-left">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="required_product" value="{{ __('Required products or services') }}" required="true"/>
                    <x-input type="text" id="required_product" name="required_product"
                             wire:model="form.required_product" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.required_product') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-6 md:mt-0">
                    <x-label for="coverages" value="{{ __('Coverage') }}" required="true" help="{{ __('You must enter the cities where required') }}"/>
                    @php
                        $arrayCoverages = $coverages
                            ->filter(fn ($coverage) => isset($coverage->coverageable))
                            ->map(function ($coverage) {
                                return [
                                    'id' => $coverage->id,
                                    'name' => $coverage->getCustomName(),
                                ];
                            });
                    @endphp
                    <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form->coverages" name="coverages"/>
                    <div>
                        @error('form.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-8 normal-case text-left">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="purchase_email" value="{{ __('Send reply to email') }}"  required="true"
                             help="{{ __('You must enter the corporate email where you will receive the response to your message') }}"/>
                    <x-input type="email" id="purchase_email" name="purchase_email"
                             wire:model="form.purchase_email" class="block mt-1 w-full"/>
                    <div>
                        @error('form.purchase_email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-8 md:mt-0">
                    <x-label for="request_type" value="{{ __('Purchasing type') }}"/>
                    <x-combo id="request_type" name="request_type" wire:model="form.request_type"
                             class="w-full mt-1">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach(\App\Models\SupplierRequest::REQUEST_TYPE as $value => $requestType)
                            <option value="{{$value}}">{{ __($requestType) }}</option>
                        @endforeach
                    </x-combo>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('hide-contact-company')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Contact') }}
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
