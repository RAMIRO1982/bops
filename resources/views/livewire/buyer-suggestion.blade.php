<div>
    @if($suggestionSent)
        <flux:card class="space-y-6 !bg-green-100 border !border-green-400">
            <div>
                <flux:heading size="lg">{{ __('Suggestion sent') }}!</flux:heading>
                <flux:subheading class="!text-green-700">{{ __('Your suggestion has been sent successfully.') }}</flux:subheading>
            </div>
        </flux:card>
    @else
        <div class="space-y-4">
            <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                <div class="w-full md:w-1/2">
                    <flux:field>
                        <flux:label :badge="__('Required')">{{ __('Recommended supplier') }}</flux:label>

                        <x-supplier_suggestion.company-dropdown :options="$companies"/>

                        <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>

                        <flux:error name="form.company_id" />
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

            <div class="flex justify-start">
                <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send Suggestion') }}
                </x-button>
            </div>
        </div>
    @endif
</div>
