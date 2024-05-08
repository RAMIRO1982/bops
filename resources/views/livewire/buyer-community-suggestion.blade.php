<div>
    <button class="border border-gray-200 text-gray-500 p-2 rounded-md shadow-md cursor-pointer w-fit md:w-72 text-xs md:md:text-base text-left" wire:click="openModal">
        {{ __('Enter recommendation...') }}</button>
    <x-dialog-modal :id="$supplierRequest->id" wire:model.live="showModal">
        <x-slot name="title">{{ __('Supplier Suggestion') }}</x-slot>

        <x-slot name="content">
            @if(isset($successMessage))
                <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
            @endif
            <div class="flex">
                <div class="w-1/2 mr-4">
                    <x-label for="company" value="{{ __('Company') }}" required="true"/>
                    <x-input id="company" name="company" wire:model="form.company" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.company') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="phone" value="{{ __('Phone') }}" required="true"/>
                    <x-input id="phone" name="phone" wire:model="form.phone" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-6">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="email" value="{{ __('Contact mail') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                    <x-input id="email" name="email" wire:model="form.email" class="block mt-1 w-full"/>
                    <div>
                        @error('form.email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2 mt-6 md:mt-0">
                    <x-label for="known" value="{{ __('How did you know it?') }}"/>
                    <x-combo id="known" name="known" wire:model="form.known"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach(\App\Models\RequestSuggestion::getKnowTypes() as $value => $knowType))
                        <option value="{{$value}}">{{ __($knowType) }}</option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('form.known')<span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="website" value="{!! __('Website') !!}"/>
                    <x-input id="website" name="website" wire:model="form.website" class="block mt-1 w-full"/>
                    <div>
                        @error('form.website') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}"/>
                    <x-textarea id="description" name="description" wire:model="form.description"
                                class="block mt-1 w-full" rows="2"/>
                    <div>
                        @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('hide-supplier-suggestion-modal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send Suggestion') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
