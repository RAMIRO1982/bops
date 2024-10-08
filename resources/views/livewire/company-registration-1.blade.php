<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot:title>
            @if($reminder)
                <x-registration.reminder/>
            @else
                <x-registration.form1-heading/>
            @endif
        </x-slot:title>
        <x-slot name="content">
            <div class="space-y-6">
                @if($reminder)
                    <div class="text-lg font-bold text-[#336699] flex flex-row items-center">
                        <flux:icon.chevron-down class="!text-[#336699]"/>
                        <x-registration.form1-heading/>
                    </div>
                @endif
                @if(auth()->user()->isBuyer())
                    <flux:field class="w-full md:w-1/2">
                        <flux:label :badge="__('Required')">{{ __('Interest Categories') }}</flux:label>

                        <x-livewire-combobox-multiple :options="$purchasingSegments" name="purchasing-segments" :selected="$form1->purchasing_segments" />

                        <flux:error name="form1.purchasing_segments" />
                    </flux:field>
                    <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="form1.position_id" :label="__('Position')">
                                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                                @foreach($positions as $position)
                                    @if($position->id == $form1->position_id)
                                        <flux:option value="{{ $position->id }}" selected>{{ $position->name }}</flux:option>
                                    @else
                                        <flux:option value="{{ $position->id }}">{{ $position->name }}</flux:option>
                                    @endif
                                @endforeach
                            </flux:select>
                        </div>
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="form1.department_id" :label="__('Department')">
                                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                                @foreach($departments as $department)
                                    @if($department->id == $form1->department_id)
                                        <flux:option value="{{ $department->id }}" selected>{{ $department->name }}</flux:option>
                                    @else
                                        <flux:option value="{{ $department->id }}">{{ $department->name }}</flux:option>
                                    @endif
                                @endforeach
                            </flux:select>
                        </div>
                    </div>
                @else
                    <div class="w-full md:w-1/2">
                        <flux:input wire:model="form1.sales_email" :label="__('Sales Email')" :badge="__('Required')"
                                    :descriptionTrailing="__('You must enter your corporate email')" />
                    </div>
                    <div class="flex flex-row space-x-4">
                        <div class="w-1/2">
                            <flux:input wire:model="form1.whatsapp" :label="__('Whatsapp')" :badge="__('Required')" />
                        </div>
                        <div class="w-1/2">
                            <flux:input wire:model="form1.phone" :label="__('Phone')" />
                        </div>
                    </div>
                    <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="form1.position_id" :label="__('Position')">
                                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                                @foreach($positions as $position)
                                    @if($position->id == $form1->position_id)
                                        <flux:option value="{{ $position->id }}" selected>{{ $position->name }}</flux:option>
                                    @else
                                        <flux:option value="{{ $position->id }}">{{ $position->name }}</flux:option>
                                    @endif
                                @endforeach
                            </flux:select>
                        </div>
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="form1.department_id" :label="__('Department')">
                                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                                @foreach($departments as $department)
                                    @if($department->id == $form1->department_id)
                                        <flux:option value="{{ $department->id }}" selected>{{ $department->name }}</flux:option>
                                    @else
                                        <flux:option value="{{ $department->id }}">{{ $department->name }}</flux:option>
                                    @endif
                                @endforeach
                            </flux:select>
                        </div>
                    </div>
                @endif
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-registration.footer/>
        </x-slot>
    </x-dialog-modal>
</div>
