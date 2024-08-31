<div>
    <div class="hidden md:flex md:items-center md:mb-2">
        <div class="flex flex-row">
            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Industry') }}" filter="industries" class="Industry" autocomplete="true">
                    @foreach($industries as $industry)
                        <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                    @endforeach
                </x-company-filter>
            </span>

                <span wire:ignore>
                <x-segment-filter :options="$segments"/>
            </span>

                <span wire:ignore>
                <x-company-filter placeholder="{{ __('Location') }}" filter="locations" class="City" autocomplete="true">
                    @foreach($locations as $city)
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </x-company-filter>
            </span>

                <span wire:ignore class="hidden lg:block">
                <x-company-filter placeholder="{{ __('Coverage') }}" filter="coverages" class="Coverage" autocomplete="true">
                    @foreach($coverages as $coverage)
                        <option value="{{ $coverage->id }}">{{ $coverage->getCustomName() }}</option>
                    @endforeach
                </x-company-filter>
            </span>

            <span wire:ignore class="hidden lg:block">
                <x-company-filter placeholder="{{ __('Activity') }}" filter="activities" class="Activity" autocomplete="true">
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}">{{ $activity->description }}</option>
                    @endforeach
                </x-company-filter>
            </span>

            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Company Type') }}" filter="company_types">
                    <option value="1">{{ __('Public') }}</option>
                    <option value="0">{{ __('Private') }}</option>
                </x-company-filter>
            </span>
            <div class="flex space-x-1 items-center">
                <div @click="otherFilters=!otherFilters" class="cursor-pointer p-1 rounded-lg hover:bg-blue-100">
                    <x-icons.vertical-adjustments class="size-8 stroke-gray-600 hover:stroke-black"
                                                  x-bind:class="{'hidden' : otherFilters === true}"
                                                  x-tooltip="{{ __('Other Filters') }}" />
                    <x-icons.minus-circle class="size-8 stroke-gray-600 hover:stroke-black"
                                          x-bind:class="{'hidden' : otherFilters === false}"/>
                </div>
                <div @click="$dispatch('clear-filters'); search=''; $dispatch('clearFilters')" x-tooltip="{{ __('Remove selected filters') }}"
                     class="cursor-pointer p-1 rounded-lg hover:bg-blue-100">
                    <x-icons.garbage class="size-7 stroke-gray-600 hover:stroke-black"/>
                </div>
            </div>
        </div>
    </div>
    <div x-cloak x-show="otherFilters" class="my-2 flex" x-transition.duration.500ms>
        <span wire:ignore>
        <x-company-filter placeholder="{{ __('Multinational') }}" filter="multinationals">
            <option value="1">{{ __('Yes') }}</option>
            <option value="0">No</option>
        </x-company-filter>
        </span>

        <span wire:ignore>
        <x-company-filter placeholder="{{ __('Employees') }}" filter="employees" class="Employee" autocomplete="true">
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->description }}</option>
            @endforeach
        </x-company-filter>
        </span>

        <span wire:ignore>
        <x-company-filter placeholder="{{ __('Sales (USD)') }}" filter="sales" class="Sale" autocomplete="true">
            @foreach($sales as $sale)
                <option value="{{ $sale->id }}">{{ $sale->description }}</option>
            @endforeach
        </x-company-filter>
        </span>

        <span wire:ignore>
        <x-company-filter placeholder="{{ __('Certification') }}" filter="certifications" class="Certification" autocomplete="true">
            @foreach($certifications as $certification)
                <option value="{{ $certification->id }}">{{ $certification->name }}</option>
            @endforeach
        </x-company-filter>
        </span>

        <span wire:ignore>
        <x-company-filter placeholder="{{ __('Payment Terms') }}" filter="payments" class="Payment" autocomplete="true">
            @foreach($payments as $payment)
                <option value="{{ $payment->id }}">{{ $payment->detail }}</option>
            @endforeach
        </x-company-filter>
        </span>

        <span wire:ignore>
            <x-company-filter placeholder="{{ __('Foundation') }}" filter="foundations" class="Foundation" autocomplete="true">
                @foreach($foundations as $foundation)
                    <option value="{{ $foundation->id }}">{{ $foundation->description }}</option>
                @endforeach
            </x-company-filter>
        </span>
    </div>
</div>
