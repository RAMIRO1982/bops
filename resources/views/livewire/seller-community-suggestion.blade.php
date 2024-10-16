<div>
    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6 max-w-4xl">
        <div class="space-y-2">
            <flux:heading size="lg" class="!text-[#336699]">
                {{ $sentApplication === false ? __('Supplier Suggestion') : __('Your application has been sent') }}
            </flux:heading>

            <flux:separator />
        </div>


        @if($sentApplication === false)
            <div class="md:flex md:space-x-4 space-y-6 md:space-y-0">
                <div class="w-full md:w-1/2">
                    <flux:field>
                        <flux:label :badge="__('Required')">{{ __('Company') }}</flux:label>

                        <x-supplier_suggestion.company-dropdown :$companies />

                        <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>

                        <flux:error name="form.company_name" />
                    </flux:field>

                </div>
                <div class="w-full md:w-1/2">
                    <flux:input :label="__('Phone') . '/Whatsapp'" :badge="__('Required')" wire:model="form.phone" />
                </div>
            </div>

            <div class="md:flex md:space-x-4 space-y-6 md:space-y-0">
                <div class="w-full md:w-1/2">
                    <flux:input :label="__('Contact mail')" :badge="__('Required')" wire:model="form.email"
                                descriptionTrailing="* {{ __('You must enter your corporate email') }}"/>
                </div>
                <div class="w-full md:w-1/2">
                    <flux:input :label="__('Website')" wire:model="form.website"/>
                </div>
            </div>

            <flux:textarea :label="__('Comments')" wire:model="form.description" rows="2" />

            @if(!empty($supplierRequest->purchase_email))
                <flux:heading class="!text-[#336699]">{{ __('The applicant has authorized the sending of proposals via email, once you click on Send you will see the email to which you can send more information about your company') }}.</flux:heading>
            @endif
        @else
            <flux:heading class="!text-[#336699]">{{ __('Your contact information has been shared with the buyer, to finalize your application, the buyer requests to receive proposals and additional information from your company in the email') }}: <span class="font-bold">{{ $supplierRequest->purchase_email }}</span></flux:heading>
        @endif

        <div class="text-right space-x-4">
            @if($sentApplication === false)
                <x-secondary-button type="button" x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); $wire.showModal = false">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send Suggestion') }}
                </x-button>
            @else
                <x-button type="button" x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); $wire.showModal = false">
                    {{ __('Close') }}
                </x-button>
            @endif
        </div>
    </flux:modal>
</div>
