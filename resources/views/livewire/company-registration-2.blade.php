<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            @if($reminder)
                <div class="font-bold">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('Make your searches more efficient!') }}
                    @else
                        {{ __('Increase your sales opportunities!') }}
                    @endif
                </div>
                <div class="text-xs text-[#336699] -mt-1">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('A little more information will allow us to provide more relevant data and connections.') }}
                    @else
                        {{ __('A little more information will allow you to stand out and be contacted easily.') }}
                    @endif
                    {{ __('It will only take you a few minutes.') }}
                </div>
            @else
                {{ __('Company Details') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if($reminder)
                <div class="text-lg font-bold text-[#336699] mb-5 flex flex-row items-center space-x-1">
                    <svg fill="#1e3a8a" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path>
                        </g>
                    </svg>
                    <div>{{ __('Company Details') }}</div>
                </div>
            @endif
            <div class="flex">
                <div class="w-full">
                    <x-label for="website" value="{{ __('Website') }}"/>
                    <x-input id="website" type="text" name="website" wire:model="form2.website" autofocus
                             autocomplete="off"  class="block mt-1 w-full"/>
                    <div>
                        @error('form2.website') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <div class="w-full">
                    <x-label for="industry" value="{{ __('Industry') }}" required="true"/>
                    <x-combo id="industry" wire:model="form2.industry" wire:change="updateSegments"
                              class="block mt-1 w-full">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach($industries as $industry)
                            <option
                                value="{{ $industry->id }}" {{ $industry->id == $form2->industry  ? 'selected' : '' }}>{{ $industry->name }}</option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('form2.industry') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="Segments" value="{{ __('Segments') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$segments" :selected="$form2->segments" name="segments"/>
                    <div>
                        @error('form2.segments') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="md:flex mt-6">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="activity" value="{{ __('Activity') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$activities" :selected="$form2->activities" name="activities" />
                    <div>
                        @error('form2.activities') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2 mt-8 md:mt-0">
                    <x-label for="type_clients" value="{{ __('Type of Clients') }}" required="true"/>
                    <x-combo id="type_clients" name="type_clients" wire:model="form2.type_clients"
                             class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                             >
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        <option value="B2C">B2C</option>
                        <option value="B2B">B2B</option>
                        <option value="B2B+B2C">B2B+B2C</option>
                    </x-combo>
                    <div>
                        @error('form2.type_clients') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-8">
                <div class="w-1/2 mr-4">
                    <x-label for="foundation_year" value="{{ __('Foundation Year') }}"/>
                    <x-input id="foundation_year" name="foundation_year" wire:model="form2.foundation_year"
                             class="block mt-1 w-full" type="number" min="1500"/>
                    <div>
                        @error('form2.foundation_year') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="tax_id" value="{{ __('Tax ID') }}"/>
                    <x-input id="tax_id" name="tax_id" wire:model="form2.tax_id" class="block mt-1 w-full"
                             />
                    <div>
                        @error('form2.tax_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-4">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}" required="true"/>
                    <x-textarea id="description" class="block mt-1 w-full" name="description"
                                wire:model="form2.description"
                                rows="2" class="block mt-1 w-full" />
                    <div>
                        @error('form2.description') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Next') }}
                <div wire:loading wire:target="save" class="ml-1">
                    <x-icons.spinner width="4" height="4"/>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
