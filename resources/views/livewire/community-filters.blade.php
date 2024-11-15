<div class="hidden md:flex md:flex-col space-y-3 ml-3">
    <div>
        <flux:subheading class="font-medium !text-zinc-400">{{ __('Search for supplier request by:') }}</flux:subheading>
    </div>
    <div class="hidden md:flex md:flex-col space-y-3 w-52">
        <div>
            <flux:autocomplete wire:model.live="segmentFilter"  :placeholder="__('Segment')">
                @foreach($segments as $segment)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $segment->id }}, filter: 'segments', class: 'Segment'})"
                    >
                        {{ $segment->name }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div>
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

        <div>
            <span wire:ignore>
                <x-date-range-picker/>
            </span>
        </div>
    </div>
    <flux:button variant="filled" icon="trash" size="sm" class="w-fit"
                 @click="$dispatch('clear-filters'); $dispatch('all')">
        {{ __('Remove filter') }}
    </flux:button>
</div>
