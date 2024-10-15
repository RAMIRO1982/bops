<div>
    <div class="hidden md:flex items-center space-x-6">
        <span wire:ignore>
            <div class="w-fit">
                <x-date-range-picker/>
            </div>
        </span>

        <div class="max-w-48">
            <flux:autocomplete wire:model.live="segmentFilter" :placeholder="__('Segments')">
                @foreach($segments as $segment)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $segment->id }}, filter: 'segments', class: 'Segment'})"
                    >
                        {{ $segment->name }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="max-w-48">
            <flux:autocomplete wire:model.live="coverageFilter" :placeholder="__('Coverage')">
                @foreach($coverages as $coverage)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $coverage->id }}, filter: 'coverages', class: 'Coverage'})"
                    >
                        {{ $coverage->getCustomName() }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="max-w-48">
            <flux:autocomplete wire:model.live="requestFilter" :placeholder="__('Product/Service')">
                @foreach($this->supplierRequests as $supplierRequest)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: '{{ $supplierRequest->required_product }}', filter: 'required_products', class: ''})"
                    >
                        {{ $supplierRequest->required_product }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <flux:button variant="ghost" icon="trash" icon-variant="outline" x-on:click="$dispatch('clear-filters')"
                     x-tooltip="{{ __('Remove selected filters') }}" class="!ml-2">
        </flux:button>
    </div>
</div>
