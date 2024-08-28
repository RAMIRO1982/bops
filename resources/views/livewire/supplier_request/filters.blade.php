<div>
    <div class="flex items-center">
        <span wire:ignore>
            <x-company-filter placeholder="{{ __('Request Number') }}" filter="request_numbers" autocomplete="true">
                @foreach($this->supplierRequests as $supplierRequest)
                    <option value="{{ $supplierRequest->id }}">{{ $supplierRequest->id }}</option>
                @endforeach
            </x-company-filter>
        </span>

        <span wire:ignore>
            <div class="w-60 mr-4">
                <x-date-range-picker/>
            </div>
        </span>

        <span wire:ignore>
            <x-company-filter placeholder="{{ __('Segment') }}" filter="segments" class="Segment" autocomplete="true">
                @foreach($this->segments as $segment)
                    <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                @endforeach
            </x-company-filter>
        </span>

        <span wire:ignore>
            <x-company-filter placeholder="{{ __('Coverage') }}" filter="coverages" class="Coverage" autocomplete="true">
                @foreach($this->coverages as $coverage)
                    <option value="{{ $coverage->id }}">{{ $coverage->getCustomName() }}</option>
                @endforeach
            </x-company-filter>
        </span>

        <span wire:ignore>
            <x-company-filter placeholder="{{ __('Product/Service') }}" filter="required_products" autocomplete="true">
                @foreach($this->supplierRequests as $supplierRequest)
                    <option value="{{ $supplierRequest->required_product }}">{{ $supplierRequest->required_product }}</option>
                @endforeach
            </x-company-filter>
        </span>

        <div x-on:click="$dispatch('clear-filters')" x-tooltip="{{ __('Remove selected filters') }}"
             class="cursor-pointer p-1 rounded-lg hover:bg-blue-100">
            <x-icons.garbage class="size-7 stroke-gray-600 hover:stroke-black"/>
        </div>
    </div>
</div>
