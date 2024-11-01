<div class="space-y-6">
    <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
        <div class="w-full md:w-1/2">
            <flux:input wire:model="form.required_product" :label="__('Required products or services')"
                        :badge="__('Required')"/>
        </div>

        <div class="w-full md:w-1/2">
            <flux:field>
                <flux:label :badge="__('Required')">{{ __('Coverage') }}</flux:label>

                <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form->coverages" name="coverages"/>

                <flux:description>*{{ __('You must enter the cities where required') }}</flux:description>

                <flux:error name="form.coverages"/>
            </flux:field>
        </div>
    </div>

    <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
        <div class="w-full md:w-1/2">
            <flux:input wire:model="form.purchase_email" type="email" :label="__('Send proposals to email')"
                        descriptionTrailing="*{{ __('You must enter the corporate email where you will receive the proposals for your supplier request') }}"/>
        </div>
        <div class="w-full md:w-1/2">
            <flux:field>
                <flux:label :badge="__('Required')">{{ __('Supplier segment') }}</flux:label>

                <div >
                    <x-livewire-combobox-multiple :options="$segments" :selected="$form->segments" name="segments"/>
                </div>

                <flux:description>*{{ __('You cannot select more than 3 segments') }}</flux:description>

                <flux:error name="form.segments"/>
            </flux:field>
        </div>
    </div>

    <div class="md:flex md:flex-row md:space-x-4 space-y-6 md:space-y-0">
        <div class="w-full md:w-1/2">
            <flux:field>
                <flux:label>{!! __('The supplier\'s activity') !!}</flux:label>

                <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities" name="activities"/>

                <flux:error name="form.activities"/>
            </flux:field>
        </div>

        <div class="w-full md:w-1/2">
            <flux:select wire:model="form.request_type" :label="__('Request Type')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Enums\SupplierRequestType::cases() as $supplierRequestType)
                    <flux:option value="{{ $supplierRequestType->value }}">{{ __($supplierRequestType->label()) }}</flux:option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <div class="flex">
        <div class="w-full">
            <flux:textarea wire:model="form.description" :label="__('Description')" :badge="__('Required')" />
        </div>
    </div>

    <flux:fieldset>
        <flux:legend>{{ __('Tell us who will be able to see the request') }}</flux:legend>

        <div class="space-y-3">
            <flux:field variant="inline" class="w-full flex justify-between">
                <flux:switch wire:model="form.network_buyers" />
                <flux:label>{{ __('Network buyers') }}</flux:label>
                <flux:error name="form.network_buyers" />
            </flux:field>

            <flux:field variant="inline" class="w-full flex justify-between">
                <flux:switch wire:model.live="form.related_suppliers" />
                <flux:label>{{ __('Suppliers that may match the search') }}</flux:label>
                <flux:error name="form.related_suppliers" />
            </flux:field>
        </div>
    </flux:fieldset>
</div>
