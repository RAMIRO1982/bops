<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot name="title">
            @if($reminder)
                <x-registration.reminder/>
            @else
                <x-registration.form5-heading/>
            @endif
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @if($reminder)
                    <div class="flex flex-row items-center">
                        <flux:icon.chevron-down class="!text-[#336699]"/>
                        <x-registration.form5-heading/>
                    </div>
                @endif

                <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            <flux:label :badge="auth()->user()->isSeller() ? __('Required') : ''">{{ __('Certifications') }}</flux:label>

                            <x-livewire-combobox-multiple :options="$certifications" :selected="$form5->certifications"
                                                          name="certifications" tags="true"/>

                            <flux:error name="form5.certifications"/>
                        </flux:field>
                    </div>
                    <div class="w-1/2">
                        <flux:field>
                            <flux:label>{{ __('Last year sales') }}</flux:label>
                            <flux:input.group>
                                <flux:input.group.prefix>US$</flux:input.group.prefix>
                                <flux:input type="number" min="0" wire:model="form5.sales"/>
                            </flux:input.group>
                        </flux:field>
                    </div>
                </div>

                <div class="md:flex md:flex-row space-x-4 space-y-6 md:space-y-0">
                    <div class="w-1/2">
                        <flux:input type="number" min="0" wire:model="form5.employees"
                                    :label="__('Number of employees')"/>
                    </div>
                    <div class="w-full md:w-1/2">
                        <flux:field>
                            @if(auth()->user()->isBuyer())
                                <flux:label>{{ __('Payment term to suppliers') }}</flux:label>
                                <x-livewire-combobox-multiple :options="$payments" :selected="$form5->buyerPaymentTerms" name="buyer_payment_terms"/>
                                <flux:error name="form5.buyerPaymentTerms"/>
                            @else
                                <flux:label>{{ __('Payment term accepted') }}</flux:label>
                                <x-livewire-combobox-multiple :options="$payments" :selected="$form5->sellerPaymentTerms" name="seller_payment_terms"/>
                                <flux:error name="form5.sellerPaymentTerms"/>
                            @endif
                        </flux:field>
                    </div>
                </div>

                <div class="w-1/2">
                    <flux:radio.group wire:model="form5.public" :label="__('Company type')">
                        <flux:radio value="1" :label="__('Public')"  />
                        <flux:radio value="0" :label="__('Private')" checked />
                    </flux:radio.group>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-registration.footer/>
        </x-slot>
    </x-dialog-modal>
</div>
