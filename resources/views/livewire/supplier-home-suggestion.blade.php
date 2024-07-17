<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>
                    @if($sentApplication === false)
                        {{ __('Apply to the request') }}
                    @else
                        {{ __('Your application has been sent') }}
                    @endif
                </p>
                <svg viewBox="0 0 512 512" class="w-7 h-7 mb-1 fill-[#336699]">
                    <g id="Page-1" stroke="#1e3a8a" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="Combined-Shape" class="fill-[#336699]" transform="translate(64.000000, 64.000000)">
                            <path d="M384,64 L384,384 L64,384 L64,64 L384,64 Z M341.333333,106.666667 L106.666667,106.666667 L106.666667,341.333333 L341.333333,341.333333 L341.333333,106.666667 Z M320,1.42108547e-14 L320,42.6666667 L42.666,42.666 L42.6666667,320 L1.42108547e-14,320 L1.42108547e-14,1.42108547e-14 L320,1.42108547e-14 Z M298.666667,234.666667 L298.666667,277.333333 L149.333333,277.333333 L149.333333,234.666667 L298.666667,234.666667 Z M298.666667,149.333333 L298.666667,192 L149.333333,192 L149.333333,149.333333 L298.666667,149.333333 Z"></path>
                        </g>
                    </g>
                </svg>
            </div>
        </x-slot>

        <x-slot name="content">
            @if($sentApplication === false)
                @if(isset($supplierRequest))
                    <x-supplier-request-post class="-mt-2 mb-4 border pt-2 !shadow-md" :$supplierRequest />
                @endif
                <div class="flex">
                    <div class="w-1/2 mr-4">
                        <x-label for="company" value="{{ __('Company') }}" required="true"/>
                        <x-input id="company" wire:model="form.company" wire:keydown.debounce="search"
                                 wire:click.outside="hideFoundCompanies" wire:keydown.escape="hideFoundCompanies"
                                 autocomplete="off" class="block mt-1 w-full"/>
                        <div
                            class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                            <div
                                class="absolute left-0 max-w-xs w-full max-h-60 mt-1 z-10 origin-center-right overflow-auto bg-white rounded-md shadow-xl outline-none">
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
                        <div class="text-left">
                            @error('form.company') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-1/2">
                        <x-label for="phone" value="{{ __('Phone').'/Whatsapp' }}" required="true"/>
                        <x-input id="phone" name="phone" wire:model.blur="form.phone" autocomplete="off"
                                 class="block mt-1 w-full"/>
                        <div class="text-left">
                            @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="block md:flex mt-6">
                    <div class="w-full md:w-1/2 md:mr-4">
                        <x-label for="email" value="{{ __('Contact mail') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                        <x-input id="email" name="email" wire:model.blur="form.email" class="block mt-1 w-full"/>
                        <div class="text-left">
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
                    <p class="text-left font-black text-[#336699] mt-2 -mb-2">{{ __('The applicant has authorized the sending of proposals via email, once you click on Send you will see the email to which you can send more information about your company') }}.</p>
                @endif
            @else
                <div class="text-left">
                    <p class="text-base text-[#336699]">{{ __('Your contact information has been shared with the buyer, to finalize your application, the buyer requests to receive proposals and additional information from your company in the email') }}: <span class="font-bold">{{ $supplierRequest->purchase_email }}</span></p>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($sentApplication === false)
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
            @else
                <x-button x-on:click="show = false">
                    {{ __('Close') }}
                </x-button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
