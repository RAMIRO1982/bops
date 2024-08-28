<div class="md:flex">
    <div class="w-full md:w-1/2 md:mr-4">
        <x-label for="required_product" value="{{ __('Required products or services') }}" required="true"/>
        <x-input type="text" id="required_product" name="required_product"
                 wire:model="form.required_product" autocomplete="off"
                 class="block mt-1 w-full"/>
        <div>
            @error('form.required_product') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-full md:w-1/2 mt-6 md:mt-0">
        <x-label for="coverages" value="{{ __('Coverage') }}" required="true"
                 help="{{ __('You must enter the cities where required') }}"/>
        <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form->coverages" name="coverages"/>
        <div>
            @error('form.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="md:flex mt-8">
    <div class="w-full md:w-1/2 md:mr-4">
        <x-label for="purchase_email" value="{{ __('Send proposals to email') }}"
                 help="{{ __('You must enter the corporate email where you will receive the proposals for your supplier request') }}"/>
        <x-input type="email" id="purchase_email" name="purchase_email"
                 wire:model="form.purchase_email" class="block mt-1 w-full"/>
        <div>
            @error('form.purchase_email') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-full md:w-1/2 mt-6 md:mt-0">
        <x-label for="segment_id" value="{{ __('Supplier segment') }}" required="true"
                 help="{{ __('You cannot select more than 3 segments') }}"/>
        <div>
            @error('form.segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <x-livewire-combobox-multiple :options="$segments" :selected="$form->segments" name="segments"/>
    </div>
</div>
<div class="md:flex mt-8">
    <div class="w-full md:w-1/2 md:mr-4">
        <x-label for="activities" value="{!! __('The supplier\'s activity') !!}"/>
        <x-livewire-combobox-multiple :options="$activities" :selected="$form->activities" name="activities"/>
        <div>
            @error('form.activities') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-full md:w-1/2 mt-8 md:mt-0">
        <x-label for="request_type" value="{{ __('Request Type') }}"/>
        <x-combo id="request_type" name="request_type" wire:model="form.request_type"
                 class="w-full mt-1">
            <option value="">{{ __('- Please choose an option -') }}</option>
            @foreach(\App\Models\SupplierRequest::REQUEST_TYPE as $value => $requestType)
                <option value="{{$value}}">{{ __($requestType) }}</option>
            @endforeach
        </x-combo>
        <div>
            @error('form.request_type')<span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="flex mt-6">
    <div class="w-full">
        <x-label for="description" value="{{ __('Description') }}" required="true"/>
        <x-textarea id="description" name="description" wire:model="form.description"
                    class="block mt-1 w-full" rows="2"/>
        <div>
            @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
<div class="mt-6">
    <div class="w-full">
        <x-label value="{{ __('Tell us who will be able to see the request') }}"/>
        <div class="grid gap-4 md:grid-cols-2 mt-1">
            <div class="flex items-center ps-4 border border-gray-200 rounded">
                <input wire:model="form.network_buyers" id="network_buyers" type="checkbox"
                       class="w-4 h-4 bg-gray-100 border-gray-300 rounded focus:ring-2">
                <label for="network_buyers"
                       class="w-full py-4 ms-2 text-xs md:text-sm font-medium text-[#336699]">{{ __('Network buyers') }}</label>
                @error('form.network_buyers')
                <div><span class="text-danger">{{ $message }}</span></div> @enderror
            </div>
            <div class="flex items-center ps-4 border border-gray-200 rounded">
                <input wire:model="form.related_suppliers" id="related_suppliers" type="checkbox"
                       class="w-4 h-4 bg-gray-100 border-gray-300 rounded">
                <label for="related_suppliers"
                       class="w-full py-4 ms-2 me-2 text-xs md:text-sm font-medium text-[#336699]">{{ __('Suppliers that may match the search') }}</label>
                @error('form.related_suppliers')
                <div><span class="text-danger">{{ $message }}</span></div>@enderror
            </div>
        </div>
    </div>
</div>
