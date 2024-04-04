<div>
    <x-dialog-modal wire:model.live="showModal">
        @if(auth()->user()->need->type == 'buyer')
            <x-slot name="title">{{ __('Buyer Information') }}</x-slot>
        @else
            <x-slot name="title">{{ __('Seller Information') }}</x-slot>
        @endif
        <x-slot name="content">
            <div class="flex">
                <div class="w-1/2 mr-4">
                    @if(auth()->user()->need->type == 'buyer')
                        <x-label for="purchasing_segments" value="{{ __('Purchasing Segments') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$purchasingSegments" name="purchasing-segments"
                                                      :selected="$form1->purchasing_segments" />
                        <div>
                            @error('form1.purchasing_segments') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <x-label for="sales_email" value="{{ __('Sales Email') }}" required="true"/>
                        <x-input type="email" id="sales_email" name="sales_email" wire:model.blur="form1.sales_email"
                                 class="block mt-1 w-full" wire:change.debounce.500ms="storeField"/>
                        <div>
                            @error('form1.sales_email') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
                <div class="w-1/2">
                    @if(auth()->user()->need->type == 'buyer')
                        <x-label for="position_id" value="{{ __('Position') }}"/>
                        <x-combo id="position_id" wire:model.blur="form1.position_id"
                                 wire:change.debounce.500ms="storeField" class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($positions as $position)
                                <option
                                    value="{{ $position->id }}" {{ $position->id == $form1->position_id  ? 'selected' : '' }}>{{ $position->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    @else
                        <x-label for="whatsapp" value="{{ __('Whatsapp') }}" required="true"/>
                        <x-input id="whatsapp" name="whatsapp" wire:model.blur="form1.whatsapp" class="block mt-1 w-full"
                                 wire:change.debounce.500ms="storeField"/>
                        <div>
                            @error('form1.whatsapp') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-1/2 mr-4">
                    @if(auth()->user()->need->type == 'buyer')
                        <x-label for="department_id" value="{{ __('Department') }}"/>
                        <x-combo id="department_id" wire:model.blur="form1.department_id"
                                 wire:change.debounce.500ms="storeField" class="block mt-1 w-full">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach($departments as $department)
                                <option
                                    value="{{ $department->id }}" {{ $department->id == $form1->department_id  ? 'selected' : '' }}>{{ $department->name }}
                                </option>
                            @endforeach
                        </x-combo>
                    @else
                        <x-label for="phone" value="{{ __('Phone') }}"/>
                        <x-input id="phone" name="phone" wire:model.blur="form1.phone" class="block mt-1 w-full"
                                 wire:change.debounce.500ms="storeField"/>
                        <div>
                            @error('form1.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
                @if(auth()->user()->need->type == 'seller')
                    <div class="w-1/2">
                        <x-label for="position_id" value="{{ __('Position') }}"/>
                        <x-combo id="position_id" wire:model.blur="form1.position_id"
                                 wire:change.debounce.500ms="storeField" class="block mt-1 w-full">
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
                    <div class="w-1/2">
                        <x-label for="department_id" value="{{ __('Department') }}"/>
                        <x-combo id="department_id" wire:model.blur="form1.department_id"
                                 wire:change.debounce.500ms="storeField" class="block mt-1 w-full">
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
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
