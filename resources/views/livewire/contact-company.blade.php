<div class="!ml-0">
    <x-dialog-modal id="contact-company" wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <flux:heading class="!text-[#336699]" size="lg">{{ __('Contact company') }}</flux:heading>
                <flux:icon.chat-bubble-bottom-center-text class="!text-[#336699]"/>
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">

                <div class="w-full">
                    <flux:input wire:model="form.required_product" :label="__('Required products or services')" :badge="__('Required')" />
                </div>

                <div class="w-full">
                    <flux:field class="w-full">
                        <flux:label :badge="__('Required')">{{ __('Coverage') }}</flux:label>

                        <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form->coverages" name="coverages"/>

                        <flux:description>*{{ __('You must enter the cities where required') }}</flux:description>

                        <flux:error name="form.coverages"/>
                    </flux:field>
                </div>

                <div class="md:flex md:space-x-4 space-y-6 md:space-y-0">
                    <div class="w-full md:w-1/2">
                        <flux:input wire:model="form.purchase_email" type="email"  :label="__('Send reply to email')"
                                    :badge="__('Required')"
                                    descriptionTrailing="*{{ __('You must enter the corporate email where you will receive the response to your message') }}" />
                    </div>
                    <div class="w-full md:w-1/2">
                        <flux:select wire:model="form.request_type" :label="__('Purchasing type')" >
                            <flux:option>{{ __('- Please choose an option -') }}</flux:option>
                            @foreach(\App\Enums\SupplierRequestType::cases() as $supplierRequestType)
                                <flux:option value="{{ $supplierRequestType->value }}">{{ __($supplierRequestType->label()) }}</flux:option>
                            @endforeach
                        </flux:select>
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button type="button" x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button type="submit" class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Contact') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
