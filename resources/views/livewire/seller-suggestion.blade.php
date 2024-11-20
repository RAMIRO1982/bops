<div>
    @if(Gate::denies('apply', $supplierRequest) || $suggestionSent)
        <flux:card class="space-y-6 !bg-green-100 !border !border-green-400">
            <div>
                <flux:heading size="lg">{{ __('Your application has been sent successfully') }}!</flux:heading>
                @if($supplierRequest->purchase_email)
                    <flux:subheading class="!text-green-700">{{ __('Your contact information has been shared with the buyer, to finalize your application, the buyer requests to receive proposals and additional information from your company in the email') }}: <span class="font-bold">{{ $supplierRequest->purchase_email }}</span></flux:subheading>
                @else
                    <flux:subheading class="!text-green-700">{{ __('Your contact information has been shared with the buyer') }}</flux:subheading>
                @endif
            </div>
        </flux:card>
    @else
        <div class="space-y-4">
            <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                <div class="w-full md:w-1/2">
                    <flux:field>
                        <flux:label :badge="__('Required')">{{ __('Company') }}</flux:label>

                        <x-supplier_suggestion.company-dropdown :options="$companies" :value="$form->company_id"/>

                        <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>

                        <flux:error name="form.company_id" />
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
                <flux:heading class="!text-[#336699]">* {{ __('The applicant has authorized the sending of proposals via email, once you click on Send you will see the email to which you can send more information about your company') }}.</flux:heading>
            @endif

            <div class="flex justify-start">
                <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send Suggestion') }}
                </x-button>
            </div>
        </div>
    @endif
</div>
