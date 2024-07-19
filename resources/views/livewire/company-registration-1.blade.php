<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot:title>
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
                @if(auth()->user()->need->type == 'buyer')
                    {{ __('Buyer Information') }}
                @else
                    {{ __('Seller Information') }}
                @endif
            @endif
        </x-slot:title>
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
                    <div>
                        @if(auth()->user()->need->type == 'buyer')
                            {{ __('Buyer Information') }}
                        @else
                            {{ __('Seller Information') }}
                        @endif
                    </div>
                </div>
            @endif
            @if(auth()->user()->need->type == 'buyer')
                <div class="flex">
                    <div class="w-full">
                        <x-label for="purchasing_segments" value="{{ __('Interest Categories') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$purchasingSegments" name="purchasing-segments" :selected="$form1->purchasing_segments" />
                        <div>
                            @error('form1.purchasing_segments') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @else
                <div class="flex">
                    <div class="w-full md:w-1/2">
                        <x-label for="sales_email" value="{{ __('Sales Email') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                        <x-input type="email" id="sales_email" name="sales_email" wire:model="form1.sales_email"
                                 class="block mt-1 w-full" />
                        <div>
                            @error('form1.sales_email') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->need->type == 'buyer')
                <div class="flex mt-6">
                    <div class="w-1/2 mr-4">
                        <x-label for="position_id" value="{{ __('Position') }}"/>
                        <x-combo id="position_id" wire:model="form1.position_id"
                                 class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($positions as $position)
                                <option
                                    value="{{ $position->id }}" {{ $position->id == $form1->position_id  ? 'selected' : '' }}>{{ $position->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    </div>
                    <div class="w-1/2">
                        <x-label for="department_id" value="{{ __('Department') }}"/>
                        <x-combo id="department_id" wire:model="form1.department_id"
                                  class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($departments as $department)
                                <option
                                    value="{{ $department->id }}" {{ $department->id == $form1->department_id  ? 'selected' : '' }}>{{ $department->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    </div>
                </div>
            @else
                <div class="flex mt-4">
                    <div class="w-1/2 mr-4">
                        <x-label for="whatsapp" value="{{ __('Whatsapp') }}" required="true"/>
                        <x-input id="whatsapp" name="whatsapp" wire:model="form1.whatsapp" class="block mt-1 w-full"
                        />
                        <div>
                            @error('form1.whatsapp') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-1/2">
                        <x-label for="phone" value="{{ __('Phone') }}"/>
                        <x-input id="phone" name="phone" wire:model="form1.phone" class="block mt-1 w-full"
                        />
                        <div>
                            @error('form1.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="flex mt-4">
                    <div class="w-1/2 mr-4">
                        <x-label for="position_id" value="{{ __('Position') }}"/>
                        <x-combo id="position_id" wire:model="form1.position_id"
                                 class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($positions as $position)
                                <option
                                    value="{{ $position->id }}" {{ $position->id == $form1->position_id  ? 'selected' : '' }}>{{ $position->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    </div>
                    <div class="w-1/2">
                        <x-label for="department_id" value="{{ __('Department') }}"/>
                        <x-combo id="department_id" wire:model="form1.department_id"
                                  class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($departments as $department)
                                <option
                                    value="{{ $department->id }}" {{ $department->id == $form1->department_id  ? 'selected' : '' }}>{{ $department->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    </div>
                </div>
            @endif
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
