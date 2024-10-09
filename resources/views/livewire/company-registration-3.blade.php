<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot name="title">
            @if($reminder)
                <x-registration.reminder/>
            @else
                <x-registration.form3-heading/>
            @endif
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @if($reminder)
                    <div class="flex flex-row items-center">
                        <flux:icon.chevron-down class="!text-[#336699]"/>
                        <x-registration.form3-heading/>
                    </div>
                @endif

                <div class="w-full">
                    <flux:input wire:model="form3.address" :label="__('Company main address')"/>
                </div>

                <div class="md:flex md:space-x-4 space-y-6 md:space-y-0">
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label :badge="__('Required')">{{ __('Location') }}</flux:label>

                            <x-livewire-combobox-multiple :options="$locations" :selected="$form3->locations"
                                                          name="locations"/>

                            <flux:error name="form3.locations"/>
                        </flux:field>
                    </div>
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label :badge="auth()->user()->isSeller() ? __('Required') : ''">{{ __('Coverage') }}</flux:label>

                            @php
                                $arrayCoverages = $coverages
                                    ->map(function ($coverage) {
                                        return [
                                            'id' => $coverage->id,
                                            'name' => $coverage->getCustomName(),
                                        ];
                                    });
                            @endphp

                            <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form3->coverages"
                                                          name="coverages"/>

                            <flux:error name="form3.coverages"/>
                        </flux:field>
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-registration.footer/>
        </x-slot>
    </x-dialog-modal>
</div>
