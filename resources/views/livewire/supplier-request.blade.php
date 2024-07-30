<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Supplier request') }}</p>
                <x-icons.user.plus/>
            </div>
        </x-slot>

        <x-slot name="content">
            @if($successMessage)
                <div class="flex flex-col items-center justify-center">
                    <div class="text-2xl text-[#336699]">{{ __('Your request has been successfully published!') }}</div>
                    <div class="text-base text-[#336699] text-center mt-3">{{ __('You will be receiving recommendations from the community over the course of the next 6 hours.') }}</div>
                </div>
            @else
                <div class="md:flex">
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
                        <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form->coverages" name="coverages"/>
                        <div>
                            @error('form.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="md:flex mt-8">
                    <div class="w-full md:w-1/2 md:mr-4">
                        <x-label for="purchase_email" value="{{ __('Send proposals to email') }}" help="{{ __('You must enter the corporate email where you will receive the proposals for your supplier request') }}"/>
                        <x-input type="email" id="purchase_email" name="purchase_email"
                                 wire:model="form.purchase_email" class="block mt-1 w-full"/>
                        <div>
                            @error('form.purchase_email') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 mt-6 md:mt-0">
                        <x-label for="segment_id" value="{{ __('Supplier segment') }}" required="true" help="{{ __('You cannot select more than 3 segments') }}" />
                        <div>
                            @error('form.segments') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <x-livewire-combobox-multiple :options="$segments" :selected="$form->segments" name="segments"/>
                    </div>
                </div>
                <div class="md:flex mt-8">
                    <div class="w-full md:w-1/2 md:mr-4">
                        <x-label for="activities" value="{!! __('The supplier\'s activity') !!}"/>
                        <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities" name="activities"/>
                        <div>
                            @error('form.activities') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 mt-8 md:mt-0">
                        <x-label for="request_type" value="{{ __('Request Type') }}"/>
                        <x-combo id="request_type" name="request_type" wire:model="form.request_type"
                                 class="w-full mt-1">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach(\App\Models\SupplierRequest::REQUEST_TYPE as $value => $requestType)
                                <option value="{{$value}}">{{ __($requestType) }}</option>
                            @endforeach
                        </x-combo>
                        <div>
                            @error('form.request_type')<span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="flex mt-6">
                    <div class="w-full">
                        <x-label for="description" value="{{ __('Description') }}" required="true"/>
                        <x-textarea id="description" name="description" wire:model="form.description"
                                    class="block mt-1 w-full" rows="2"/>
                        <div>
                            @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <div class="w-full">
                        <x-label value="{{ __('Tell us who will be able to see the request') }}"/>
                        <div class="grid gap-4 md:grid-cols-2 mt-1">
                            <div class="flex items-center ps-4 border border-gray-200 rounded">
                                <input wire:model="form.network_buyers" id="network_buyers" type="checkbox"
                                       class="w-4 h-4 bg-gray-100 border-gray-300 rounded focus:ring-2">
                                <label for="network_buyers"
                                       class="w-full py-4 ms-2 text-xs md:text-sm font-medium text-[#336699]">{{ __('Network buyers') }}</label>
                                @error('form.network_buyers')<div><span class="text-danger">{{ $message }}</span></div> @enderror
                            </div>
                            <div class="flex items-center ps-4 border border-gray-200 rounded">
                                <input wire:model="form.related_suppliers" id="related_suppliers" type="checkbox"
                                       class="w-4 h-4 bg-gray-100 border-gray-300 rounded">
                                <label for="related_suppliers"
                                       class="w-full py-4 ms-2 me-2 text-xs md:text-sm font-medium text-[#336699]">{{ __('Suppliers that may match the search') }}</label>
                                @error('form.related_suppliers')<div><span class="text-danger">{{ $message }}</span></div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($successMessage)
                <x-secondary-button x-on:click="{{ $refreshPageOnClose ? 'window.location.reload();' : '' }} show = false">
                    {{ __('Close') }}
                </x-secondary-button>
            @else
                <x-secondary-button x-on:click="show = false">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send request') }}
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
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
