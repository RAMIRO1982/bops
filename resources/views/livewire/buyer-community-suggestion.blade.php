<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Supplier Suggestion') }}</p>
                <x-icons.thumb.up/>
            </div>
        </x-slot>

        <x-slot name="content">
        @if(isset($successMessage))
                <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
            @endif
            @if(isset($supplierRequest))
                <x-supplier-request-post :$supplierRequest
                    @class(['-mt-2 mb-4 border pt-2', '!bg-gray-200 !shadow-none' => $supplierRequest->state == 'finished', '!shadow-md' => $supplierRequest->state == 'active'])
                />
            @endif
            <div class="md:flex">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="company" value="{{ __('Recommended supplier') }}" required="true"/>
                    <x-supplier_suggestion.company-dropdown :$companies />
                    <x-supplier_suggestion.company_confirmation_modal :$confirmedCompany/>
                    <div>
                        @error('form.company_name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full mt-6 md:w-1/2 md:mt-0">
                    <x-label for="phone" value="{!! __('Supplier\'s phone/WhatsApp') !!}"/>
                    <x-input id="phone" name="phone" wire:model="form.phone" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-6">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="email" value="{{ __('Supplier email') }}" />
                    <x-input id="email" name="email" wire:model="form.email" class="block mt-1 w-full"/>
                    <div>
                        @error('form.email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-6 md:mt-0">
                    <x-label for="known" value="{{ __('How did you know it?') }}"/>
                    <x-combo id="known" name="known" wire:model="form.known" class="w-full mt-1">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach(\App\Models\RequestSuggestion::KNOWN_TYPES as $value => $knowType))
                            <option value="{{ $value }}">{{ __($knowType) }}</option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('form.known')<span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="website" value="{!! __('Supplier website') !!}"/>
                    <x-input id="website" name="website" wire:model="form.website" class="block mt-1 w-full"/>
                    <div>
                        @error('form.website') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Comments') }}"/>
                    <x-textarea id="description" name="description" wire:model="form.description"
                                class="block mt-1 w-full" rows="2"/>
                    <div>
                        @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button x-on:click="$dispatch('clear-selected-company'); $dispatch('remove-confirm-company'); show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send Suggestion') }}
                <div wire:loading wire:target="save" class="ml-1">
                    <x-icons.spinner class="!w-4"/>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
