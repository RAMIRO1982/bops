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

            <div class="min-w-40">
                <flux:autocomplete wire:model.live="companyTypeFilter" :placeholder="__('Company Type')">
                        <flux:autocomplete.item
                            x-on:click="$dispatch('add-filter', {id: 1, filter: 'company_types', class: ''})">
                            {{ __('Public') }}
                        </flux:autocomplete.item>
                        <flux:autocomplete.item
                            x-on:click="$dispatch('add-filter', {id: 0, filter: 'company_types', class: ''})">
                            {{ __('Private') }}
                        </flux:autocomplete.item>
                </flux:autocomplete>
            </div>

            <div class="flex flex-row items-center justify-end -space-x-4">
                <div @click="otherFilters=!otherFilters">
                    <flux:button variant="ghost"
                                 x-bind:class="{'hidden' : otherFilters === true}" x-tooltip="{{ __('Other Filters') }}"
                    >
                        <flux:icon.adjustments-vertical/>
                    </flux:button>
                    <flux:button variant="ghost" x-bind:class="{'hidden' : otherFilters === false}">
                        <flux:icon.minus-circle/>
                    </flux:button>
                </div>
                <flux:button variant="ghost"
                             @click="$dispatch('clear-filters'); search=''; $dispatch('clearFilters')"
                             x-tooltip="{{ __('Remove selected filters') }}">
                    <flux:icon.trash/>
                </flux:button>
            </div>
        </div>
    </div>
    <div x-cloak x-show="otherFilters" class="my-2 flex flex-row space-x-4" x-transition.duration.250ms>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="multinationalFilter" :placeholder="__('Multinational')">
                <flux:autocomplete.item
                    x-on:click="$dispatch('add-filter', {id: 1, filter: 'multinationals', class: ''})">
                    {{ __('Yes') }}
                </flux:autocomplete.item>
                <flux:autocomplete.item
                    x-on:click="$dispatch('add-filter', {id: 0, filter: 'multinationals', class: ''})">
                    {{ __('No') }}
                </flux:autocomplete.item>
            </flux:autocomplete>
        </div>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="employeeFilter" :placeholder="__('Employees')">
                @foreach($employees as $employee)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $employee->id }}, filter: 'employees', class: 'Employee'})"
                    >
                        {{ $employee->description }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="saleFilter" :placeholder="__('Sales (USD)')">
                @foreach($sales as $sale)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $sale->id }}, filter: 'sales', class: 'Sale'})"
                    >
                        {{ $sale->description }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="certificationFilter" :placeholder="__('Certification')">
                @foreach($certifications as $certification)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $certification->id }}, filter: 'certifications', class: 'Certification'})"
                    >
                        {{ $certification->name }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="paymentFilter" :placeholder="__('Payment Terms')">
                @foreach($payments as $payment)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $payment->id }}, filter: 'payments', class: 'Payment'})"
                    >
                        {{ $payment->detail }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>

        <div class="min-w-40 max-w-[173px]">
            <flux:autocomplete wire:model.live="foundationFilter" :placeholder="__('Foundation')">
                @foreach($foundations as $foundation)
                    <flux:autocomplete.item
                        x-on:click="$dispatch('add-filter', {id: {{ $foundation->id }}, filter: 'foundations', class: 'Foundation'})"
                    >
                        {{ $foundation->description }}
                    </flux:autocomplete.item>
                @endforeach
            </flux:autocomplete>
        </div>
    </div>
</div>
