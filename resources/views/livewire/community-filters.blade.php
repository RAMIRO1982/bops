<div>
    <h2 class="hidden md:block text-lg font-bold mb-4 text-[#336699]">{{ __('Search for supplier request by:') }}</h2>
    <ul class="hidden md:block space-y-2 w-56">
        <div class="mb-2">
            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Segment') }}" filter="segments" class="Segment" autocomplete="true">
                    @foreach($segments as $segment)
                        <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                    @endforeach
                </x-company-filter>
            </span>
        </div>
        <div class="mb-2">
            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Coverage') }}" filter="coverages" class="Coverage" autocomplete="true">
                    @foreach($coverages as $coverage)
                        <option value="{{ $coverage->id }}">{{ $coverage->getCustomName() }}</option>
                    @endforeach
                </x-company-filter>
            </span>
        </div>
        <div class="mb-2">
            <span wire:ignore>
                <x-date-range-picker/>
            </span>
        </div>
    </ul>
    <x-button @click="$dispatch('clear-filters'); $dispatch('all')"
              class="hidden md:inline-flex !bg-gray-300 hover:!bg-gray-400 !text-gray-800 !py-1 !px-2 !tracking-tight mt-4">
        <x-icons.garbage class="w-5 mr-1" />
        <div>{{ __('Remove filter') }}</div>
    </x-button>
</div>
