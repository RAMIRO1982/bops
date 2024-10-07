<div class="hidden md:flex md:flex-col space-y-6 w-fit">
    <flux:heading size="lg">{{ __('Search for supplier request by:') }}</flux:heading>
    <ul class="hidden md:flex md:flex-col space-y-3 w-56">
        <div>
            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Segment') }}" filter="segments" class="Segment" autocomplete="true">
                    @foreach($segments as $segment)
                        <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                    @endforeach
                </x-company-filter>
            </span>
        </div>
        <div>
            <span wire:ignore>
                <x-company-filter placeholder="{{ __('Coverage') }}" filter="coverages" class="Coverage" autocomplete="true">
                    @foreach($coverages as $coverage)
                        <option value="{{ $coverage->id }}">{{ $coverage->getCustomName() }}</option>
                    @endforeach
                </x-company-filter>
            </span>
        </div>
        <div>
            <span wire:ignore>
                <x-date-range-picker/>
            </span>
        </div>
    </ul>
    <flux:button variant="filled" icon="trash" icon-variant="outline" size="sm" @click="$dispatch('clear-filters'); $dispatch('all')">
        {{ __('Remove filter') }}
    </flux:button>
</div>
