<div>
    <x-dialog-modal wire:model.live="showModal">
        @if(auth()->user()->need->type == 'buyer')
            <x-slot name="title">{{ __('Buyer Information') }}</x-slot>
        @else
            <x-slot name="title">{{ __('Seller Information') }}</x-slot>
        @endif
        <x-slot name="content">
            <div class="md:flex">
                <div class="w-full md:w-1/2 mb-6 md:mb-0 md:mr-4">
                    @if(auth()->user()->need->type == 'buyer')
                        <x-label for="purchasing_segments" value="{{ __('Purchasing Segments') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$purchasingSegments" name="purchasing-segments" :selected="$form1->purchasing_segments" :widthMd="304" />
                        <div>
                            @error('form1.purchasing_segments') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <x-label for="sales_email" value="{{ __('Sales Email') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                        <x-input type="email" id="sales_email" name="sales_email" wire:model="form1.sales_email"
                                 class="block mt-1 w-full" />
                        <div>
                            @error('form1.sales_email') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
                <div class="w-full md:w-1/2">
                    @if(auth()->user()->need->type == 'buyer')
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
                    @else
                        <x-label for="whatsapp" value="{{ __('Whatsapp') }}" required="true"/>
                        <x-input id="whatsapp" name="whatsapp" wire:model="form1.whatsapp" class="block mt-1 w-full"
                                 />
                        <div>
                            @error('form1.whatsapp') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
            </div>
            <div class="md:flex mt-4 md:mt-6">
                <div class="w-full md:w-1/2 md:mr-4">
                    @if(auth()->user()->need->type == 'buyer')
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
                    @else
                        <x-label for="phone" value="{{ __('Phone') }}"/>
                        <x-input id="phone" name="phone" wire:model="form1.phone" class="block mt-1 w-full"
                                 />
                        <div>
                            @error('form1.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
                @if(auth()->user()->need->type == 'seller')
                    <div class="w-full md:w-1/2 mt-4 md:mt-0">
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
                @endif
            </div>
            @if(auth()->user()->need->type == 'seller')
                <div class="flex mt-6">
                    <div class="w-full md:w-1/2">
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
                <div wire:loading wire:target="save">
                    <svg aria-hidden="true"
                         class="inline w-4 h-4 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600 ml-1"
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
