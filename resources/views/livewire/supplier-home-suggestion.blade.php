<div>
    <svg viewBox="0 0 512 512" class="w-8 h-8 cursor-pointer" x-data x-tooltip="{{ __('Request details') }}" wire:click="openModal">
        <g id="Page-1" stroke="#1E3A8A" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="Combined-Shape" class="fill-blue-900" transform="translate(64.000000, 64.000000)">
                <path d="M384,64 L384,384 L64,384 L64,64 L384,64 Z M341.333333,106.666667 L106.666667,106.666667 L106.666667,341.333333 L341.333333,341.333333 L341.333333,106.666667 Z M320,1.42108547e-14 L320,42.6666667 L42.666,42.666 L42.6666667,320 L1.42108547e-14,320 L1.42108547e-14,1.42108547e-14 L320,1.42108547e-14 Z M298.666667,234.666667 L298.666667,277.333333 L149.333333,277.333333 L149.333333,234.666667 L298.666667,234.666667 Z M298.666667,149.333333 L298.666667,192 L149.333333,192 L149.333333,149.333333 L298.666667,149.333333 Z"></path>
            </g>
        </g>
    </svg>
    <x-dialog-modal :id="$supplierRequest->id" wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>
                    @if($sentApplication === false)
                        {{ __('Apply to the request') }}
                    @else
                        {{ __('Your application has been sent') }}
                    @endif
                </p>
                <svg viewBox="0 0 512 512" class="w-7 h-7 mb-1 fill-blue-900">
                    <g id="Page-1" stroke="#1e3a8a" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Combined-Shape" class="fill-blue-900" transform="translate(64.000000, 64.000000)">
                            <path d="M384,64 L384,384 L64,384 L64,64 L384,64 Z M341.333333,106.666667 L106.666667,106.666667 L106.666667,341.333333 L341.333333,341.333333 L341.333333,106.666667 Z M320,1.42108547e-14 L320,42.6666667 L42.666,42.666 L42.6666667,320 L1.42108547e-14,320 L1.42108547e-14,1.42108547e-14 L320,1.42108547e-14 Z M298.666667,234.666667 L298.666667,277.333333 L149.333333,277.333333 L149.333333,234.666667 L298.666667,234.666667 Z M298.666667,149.333333 L298.666667,192 L149.333333,192 L149.333333,149.333333 L298.666667,149.333333 Z"></path>
                        </g>
                    </g>
                </svg>
            </div>
        </x-slot>

        <x-slot name="content">
            @if($sentApplication === false)
                <x-supplier-request-post class="-mt-2 mb-4 border pt-2 !shadow-md" :supplierRequest="$supplierRequest" />
                <div class="flex">
                    <div class="w-1/2 mr-4">
                        <x-label for="company" value="{{ __('Company') }}" required="true"/>
                        <x-input id="company" name="company" wire:model.blur="form.company" autocomplete="off"
                                 class="block mt-1 w-full"/>
                        <div>
                            @error('form.company') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-1/2">
                        <x-label for="phone" value="{{ __('Phone').'/Whatsapp' }}" required="true"/>
                        <x-input id="phone" name="phone" wire:model.blur="form.phone" autocomplete="off"
                                 class="block mt-1 w-full"/>
                        <div>
                            @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="block md:flex mt-6">
                    <div class="w-full md:w-1/2 md:mr-4">
                        <x-label for="email" value="{{ __('Contact mail') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                        <x-input id="email" name="email" wire:model.blur="form.email" class="block mt-1 w-full"/>
                        <div>
                            @error('form.email') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 mt-6 md:mt-0">
                        <x-label for="website" value="{!! __('Website') !!}"/>
                        <x-input id="website" name="website" wire:model.blur="form.website" class="block mt-1 w-full"/>
                        <div>
                            @error('form.website') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="block md:flex mt-6">
                    <div class="w-full">
                        <x-label for="description" value="{{ __('Comments') }}"/>
                        <x-textarea id="description" name="description" wire:model.blur="form.description"
                                    class="block mt-1 w-full" rows="2"/>
                        <div>
                            @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                @if(!empty($supplierRequest->purchase_email))
                    <p class="text-left font-black text-blue-900 mt-2 -mb-2">{{ __('The applicant has authorized the sending of proposals via email, once you click on Send you will see the email to which you can send more information about your company') }}.</p>
                @endif
            @else
                <div class="text-left">
                    <p class="text-base text-blue-900">{{ __('Your contact information has been shared with the buyer, to finalize your application, the buyer requests to receive proposals and additional information from your company in the email') }}: <span class="font-bold">{{ $supplierRequest->purchase_email }}</span></p>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($sentApplication === false)
                <x-secondary-button wire:click="$dispatch('hide-supplier-suggestion-modal')" wire:loading.attr="disabled">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send Suggestion') }}
                </x-button>
            @else
                <x-button wire:click="$dispatch('hide-supplier-suggestion-modal')" wire:loading.attr="disabled">
                    {{ __('Close') }}
                </x-button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
