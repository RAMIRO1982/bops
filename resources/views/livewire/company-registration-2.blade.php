<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot name="title">
            @if($reminder)
                <x-registration.reminder/>
            @else
                <x-registration.form2-heading/>
            @endif
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @if($reminder)
                    <div class="flex flex-row items-center">
                        <flux:icon.chevron-down class="!text-[#336699]"/>
                        <x-registration.form2-heading/>
                    </div>
                @endif

                <div class="w-full">
                    <flux:input wire:model="form2.website" :label="__('Website')"/>
                </div>

                <div class="w-full">
                    <flux:select wire:model="form2.industry" :label="__('Industry')" :badge="__('Required')"
                                 wire:change="updateSegments">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach($industries as $industry)
                            @if($industry->id == old('form2.industry'))
                                <flux:option value="{{ $industry->id }}" selected>{{ $industry->name }}</flux:option>
                            @else
                                <flux:option value="{{ $industry->id }}">{{ $industry->name }}</flux:option>
                            @endif
                        @endforeach
                    </flux:select>
                </div>

                <div class="w-full">
                    <flux:field>
                        <flux:label :badge="__('Required')">{{ __('Segments') }}</flux:label>

                        <x-livewire-combobox-multiple :options="$segments" :selected="$form2->segments"
                                                      name="segments"/>

                        <flux:error name="form2.segments"/>
                    </flux:field>
                </div>

                <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label :badge="__('Required')">{{ __('Activity') }}</flux:label>

                            <x-livewire-combobox-multiple :options="$activities" :selected="$form2->activities"
                                                          name="activities"/>

                            <flux:error name="form2.activities"/>
                        </flux:field>
                    </div>

                    <div class="w-full md:w-1/2">
                        <flux:select wire:model="form2.type_clients" :label="__('Type of Clients')"
                                     :badge="__('Required')">
                            <option value="">{{ __('- Please choose an option -') }}</option>
                            @foreach(['B2C', 'B2B', 'B2B+B2C'] as $typeClient)
                                @if($typeClient == old('form2.type_clients'))
                                    <flux:option value="{{ $typeClient }}" selected>{{ $typeClient }}</flux:option>
                                @else
                                    <flux:option value="{{ $typeClient }}">{{ $typeClient }}</flux:option>
                                @endif
                            @endforeach
                        </flux:select>
                    </div>
                </div>

                <div class="flex flex-row space-x-4">
                    <div class="w-1/2">
                        <flux:input type="number" min="1500" wire:model="form2.foundation_year"
                                    :label="__('Foundation Year')"/>
                    </div>
                    <div class="w-1/2">
                        <flux:input wire:model="form2.tax_id" :label="__('Tax ID')"/>
                    </div>
                </div>

                <div class="w-full">
                    <flux:textarea wire:model="form2.description" :label="__('Company description')"
                                   :badge="__('Required')"/>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-registration.footer/>
        </x-slot>
    </x-dialog-modal>
</div>
