<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            @if($sentApplication === false)
                {{ __('Supplier Suggestion') }}
            @else
                <div class="text-center">{{ __('Your application has been sent') }}</div>
            @endif
        </x-slot>

        <x-slot name="content">
            @if($sentApplication === false)
                <div class="md:flex">
                    <div class="w-full md:w-1/2 md:mr-4">
                        <x-label for="company" value="{{ __('Company') }}" required="true"/>
                        <x-supplier_suggestion.company-dropdown :$companies />
                        <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>
                        <div>
                            @error('form.company_name') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-full mt-6 md:w-1/2 md:mt-0">
                        <x-label for="phone" value="{{ __('Phone').'/Whatsapp' }}" required="true"/>
                        <x-input id="phone" name="phone" wire:model.blur="form.phone" autocomplete="off"
                                 class="block mt-1 w-full"/>
                        <div>
                            @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="md:flex mt-6">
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
                <div class="flex mt-6">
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
                    <p class="text-[#336699] text-left font-black mt-2 -mb-2">{{ __('The applicant has authorized the sending of proposals via email, once you click on Send you will see the email to which you can send more information about your company') }}.</p>
                @endif
            @else
                <div class="text-left">
                    <p class="text-[#336699] text-base">{{ __('Your contact information has been shared with the buyer, to finalize your application, the buyer requests to receive proposals and additional information from your company in the email') }}: <span class="font-bold">{{ $supplierRequest->purchase_email }}</span></p>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($sentApplication === false)
                <x-secondary-button x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); show = false">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send Suggestion') }}
                    <div wire:loading wire:target="save" class="ml-1">
                        <x-icons.spinner class="!w-4"/>
                    </div>
                </x-button>
            @else
                <x-button x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); show = false">
                    {{ __('Close') }}
                </x-button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
