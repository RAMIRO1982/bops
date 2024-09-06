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
                    <x-input id="company" wire:model="form.company" wire:keydown.debounce="search"
                             wire:click.outside="hideFoundCompanies" wire:keydown.escape="hideFoundCompanies"
                             autocomplete="off" class="block mt-1 w-full"/>
                    <div
                        class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                        <div
                            class="absolute left-0 max-w-xs w-full max-h-60 mt-1 z-10 origin-top-right overflow-auto bg-white rounded-md shadow-xl outline-none">
                            <ul class="divide-y divide-gray-200">
                                @foreach($foundCompanies as $foundCompany)
                                    <li
                                        wire:click="openConfirmCompany({{ $foundCompany->id }})"
                                        class="flex items-center cursor-pointer justify-between gap-2 w-full px-3 py-2 text-sm text-[#336699] font-bold bg-gray-50 hover:bg-blue-100 border-l border-r border-gray-200">
                                        {{ $foundCompany->name }}
                                    </li>
                                @endforeach
                                <x-confirmation-modal wire:model.live="showConfirm">
                                    <x-slot:title>
                                        @if(isset($confirmCompany))
                                            <div class="text-sm"><span class="text-base font-bold mr-1">{{ $confirmCompany->name }}:</span>{{ $confirmCompany->description }}</div>
                                        @endif
                                    </x-slot:title>
                                    <x-slot:content>
                                        <div class="text-center text-base font-bold">{{ __('Is this the company you want to recommend?') }}</div>
                                    </x-slot:content>
                                    <x-slot:footer>
                                        <div class="flex space-x-2">
                                            <x-button type="button" wire:click="confirm">{{ __('Yes') }}</x-button>
                                            <x-secondary-button type="button" wire:click="hideConfirm">{{ __('No') }}</x-secondary-button>
                                        </div>
                                    </x-slot:footer>
                                </x-confirmation-modal>
                            </ul>
                        </div>
                    </div>
                    <div>
                        @error('form.company') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full mt-6 md:w-1/2 md:mt-0 md:mr-4">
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
            <x-secondary-button x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send Suggestion') }}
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
        </x-slot>
    </x-dialog-modal>
</div>
