<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">{{ __('Supplier Request') }}</x-slot>

        <x-slot name="content">
            @if(isset($successMessage))
                <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
            @endif
            <div class="flex">
                <div class="w-1/2 mr-4">
                    <x-label for="required_product" value="{{ __('Required products or services') }}" required="true"/>
                    <x-input type="text" id="required_product" name="required_product"
                             wire:model.blur="form.required_product" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.required_product') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="coverages" value="{{ __('Coverage: cities where required') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$coverages" :selected="$form->coverages" name="coverages"/>
                    <div>
                        @error('form.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-8">
                <div class="w-1/2 mr-4">
                    <x-label for="purchase_email" value="{{ __('Contact mail (company emails only)') }}"
                             required="true"/>
                    <x-input type="email" id="purchase_email" name="purchase_email"
                             wire:model.blur="form.purchase_email" class="block mt-1 w-full"/>
                    <div>
                        @error('form.purchase_email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="segment_id" value="{{ __('Supplier segment') }}" required="true"/>
                    <x-combo id="segment_id" name="segment_id" wire:model.blur="form.segment_id"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach($segments as $segment)
                            <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('form.segment_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-1/2 mr-4">
                    <x-label for="activities" value="{!! __('The supplier\'s activity') !!}"/>
                    <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities"
                                                  name="activities"/>
                    <div>
                        @error('form.activities') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="request_type" value="{{ __('Kind of search') }}"/>
                    <x-combo id="request_type" name="request_type" wire:model.blur="form.request_type"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        <option value="urgent_purchase">{{ __('Urgent purchase') }}</option>
                        <option value="priority_purchase">{{ __('Priority purchase') }}</option>
                        <option value="regular_purchase">{{ __('Regular purchase') }}</option>
                        <option value="supplier_prospecting">{{ __('Supplier prospecting') }}</option>
                        <option value="market_quotation">{{ __('Market price quotation') }}</option>
                        <option value="bidding_process">{{ __('Bidding process') }}</option>
                    </x-combo>
                    <div>
                        @error('form.request_type')<span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-8">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}" required="true"/>
                    <x-textarea id="description" name="description" wire:model.blur="form.description"
                                class="block mt-1 w-full" rows="3"/>
                    <div>
                        @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="mt-6">
                <div class="w-full">
                    <x-label value="{{ __('Tell us who will be able to see the request') }}"/>
                    <div class="grid gap-6 md:grid-cols-2 mt-1">
                        <div class="flex items-center ps-4 border border-gray-200 rounded dark:border-gray-700">
                            <input wire:model.blur="form.network_buyers" id="network_buyers" type="checkbox"
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="network_buyers"
                                   class="w-full py-4 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Network
                                buyers</label>
                        </div>
                        <div class="flex items-center ps-4 border border-gray-200 rounded dark:border-gray-700">
                            <input wire:model.blur="form.related_suppliers" id="related_suppliers" type="checkbox"
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="related_suppliers"
                                   class="w-full py-4 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Suppliers
                                that may match the search</label>
                        </div>
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('hide-supplier-request-modal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send request') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
