<div>
    <flux:modal wire:model.self="showModal" class="space-y-6 max-w-3xl">
        <div class="space-y-2">
            <flux:heading size="lg" class="!text-[#336699]">{{ __('Supplier Suggestion') }}</flux:heading>
            <flux:separator />
        </div>

        @if(isset($successMessage))
            <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
        @endif
        @if(isset($supplierRequest))
            <x-seller-request-post :$supplierRequest class="-mt-2 mb-4 border pt-2 !shadow-md"/>
        @endif
        <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
            <div class="w-full md:w-1/2">
                <flux:field>
                    <flux:label :badge="__('Required')">{{ __('Recommended supplier') }}</flux:label>

                    <x-supplier_suggestion.company-dropdown :$companies />

                    <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>

                    <flux:error name="form.company_name" />
                </flux:field>
            </div>
            <div class="w-full md:w-1/2">
                <flux:input :label="__('Supplier\'s phone/WhatsApp')" wire:model="form.phone" />
            </div>
        </div>

        <div class="md:flex md:space-x-4 space-y-6 md:space-y-0">
            <div class="w-full md:w-1/2">
                <flux:input :label="__('Supplier email')" wire:model="form.email" />
            </div>
            <div class="w-full md:w-1/2">
                <flux:select :label="__('How did you know it?')" wire:model="form.known">
                    <option value="">{{ __('- Please choose an option -') }}</option>
                    @foreach(\App\Enums\RequestSuggestionType::cases() as $requestSuggestionType))
                        <option value="{{ $requestSuggestionType->value }}">{{ __($requestSuggestionType->label()) }}</option>
                    @endforeach
                </flux:select>
            </div>
        </div>

        <flux:input :label="__('Supplier website')" wire:model="form.website" />

        <flux:textarea :label="__('Comments')" wire:model="form.description" rows="2" />

        <div class="flex flex-row justify-end space-x-4">
            <x-secondary-button type="button"
                                x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); $wire.showModal = false"
            >
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send Suggestion') }}
            </x-button>
        </div>
    </flux:modal>
</div>
