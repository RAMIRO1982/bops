<div>
    <div class="hidden md:flex md:items-center md:mb-2">
        <div class="flex flex-row space-x-4">
            <div class="min-w-40">
                <flux:autocomplete wire:model.live="industryFilter"  :placeholder="__('Industry')">
                    @foreach($industries as $industry)
                        <flux:autocomplete.item
                            x-on:click="$dispatch('add-filter', {id: {{ $industry->id }}, filter: 'industries', class: 'Industry'})"
                        >
                            {{ $industry->name }}
                        </flux:autocomplete.item>
                    @endforeach
                </flux:autocomplete>
            </div>

            <div class="min-w-40">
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

            <div class="min-w-40">
                <flux:autocomplete wire:model.live="locationFilter" :placeholder="__('Location')">
                    @foreach($locations as $city)
                        <flux:autocomplete.item
                            x-on:click="$dispatch('add-filter', {id: {{ $city->id }}, filter: 'locations', class: 'City'})"
                        >
                            {{ $city->name }}
                        </flux:autocomplete.item>
                    @endforeach
                </flux:autocomplete>
            </div>

            <div class="min-w-40">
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

            <div class="min-w-40">
                <flux:autocomplete wire:model.live="activityFilter" :placeholder="__('Activity')">
                    @foreach($activities as $activity)
                        <flux:autocomplete.item
                            x-on:click="$dispatch('add-filter', {id: {{ $activity->id }}, filter: 'activities', class: 'Activity'})"
                        >
                            {{ $activity->description }}
                        </flux:autocomplete.item>
                    @endforeach
                </flux:autocomplete>
            </div>

            <div wire:ignore>
                <div class="w-52">
                    <x-date-range-picker/>
                </div>
            </div>

            <div class="flex flex-row items-center justify-end -space-x-2">
                <div @click="otherFilters=!otherFilters">
                    <flux:button variant="ghost"
                                 x-bind:class="{'hidden' : otherFilters === true}" x-tooltip="{{ __('Other Filters') }}">
                        <flux:icon.adjustments-vertical/>
                    </flux:button>
                    <flux:button variant="ghost" x-bind:class="{'hidden' : otherFilters === false}">
                        <flux:icon.minus-circle/>
                    </flux:button>
                </div>
                <flux:button variant="ghost" x-tooltip="{{ __('Remove selected filters') }}"
                             @click="$dispatch('clear-filters'); search=''; $dispatch('clearFilters')">
                    <flux:icon.trash/>
                </flux:button>
            </div>
        </div>
    </div>
    <div x-cloak x-show="otherFilters" class="my-2 flex" x-transition.duration.250ms>

        <div class="min-w-40 max-w-[166px]">
            <flux:autocomplete wire:model.live="requestTypeFilter" :placeholder="__('Request Type')">
                @foreach(\App\Enums\SupplierRequestType::cases() as $supplierRequestType)
                    <flux:autocomplete.item x-data
                        x-on:click="$dispatch('add-filter', {id: '{{ $supplierRequestType->value }}', filter: 'request_types', class: ''})"
                    >
                        {{ __($supplierRequestType->label()) }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>
    </div>
</div>
