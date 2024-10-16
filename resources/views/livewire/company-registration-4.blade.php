<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot name="title">
            @if($reminder)
                <x-registration.reminder/>
            @else
                <x-registration.form4-heading/>
            @endif
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @if($reminder)
                    <div class="flex flex-row items-center">
                        <flux:icon.chevron-down class="!text-[#336699]"/>
                        <x-registration.form4-heading/>
                    </div>
                @endif

                <div class="w-full">
                    <flux:input wire:model="form4.catalog" :label="__('Catalog URL')"/>
                </div>

                <div class="hidden md:space-x-4 space-y-6 md:space-y-0">
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label>{{ __('Products and Services') }}</flux:label>

                            <x-livewire-combobox-multiple :options="$products" :selected="$form4->products"
                                                          name="products" />

                            <flux:error name="form4.products"/>
                        </flux:field>
                    </div>

                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label>{{ __('Clients') }}</flux:label>

                            <x-livewire-combobox-multiple :options="$clients" :selected="$form4->clients"
                                                          name="clients" />

                            <flux:error name="form4.clients"/>
                        </flux:field>
                    </div>
                </div>

                <div class="w-full">
                    <flux:textarea wire:model="form4.differential"
                                   :label="__('Differential between the company and its competitors')"/>
                </div>

                <div class="w-full">
                    <flux:input wire:model="form4.video_link" :label="__('Video URL')"/>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-registration.footer/>
        </x-slot>
    </x-dialog-modal>
</div>
