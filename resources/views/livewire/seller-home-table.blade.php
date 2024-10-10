<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg">
            <flux:table class="w-full">
                <flux:columns class="!bg-[#336699]">
                    <flux:column class="hidden md:flex justify-center !text-white">{{ __('Company') }}</flux:column>
                    <flux:column class="!text-white">{{ __('Product/Service') }}</flux:column>
                    <flux:column class="flex justify-center !text-white">{{ __('State') }}</flux:column>
                    <flux:column class="hidden md:table-cell !text-white">{{ __('Segment') }}</flux:column>
                    <flux:column class="hidden md:table-cell !text-white">{{ __('Coverage') }}</flux:column>
                    <flux:column class="hidden md:table-cell !text-white">{{ __('Activity') }}</flux:column>
                    <flux:column class="!w-24"></flux:column>
                </flux:columns>
                <flux:rows>
                @forelse($supplierRequests as $i => $supplierRequest)
                    <flux:row wire:key="{{ $supplierRequest->id }}">
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-row !items-center !justify-center !space-x-3">
                                @if($supplierRequest->user->company->logo)
                                    <flux:avatar size="xs" class="flex !items-center" src="{{ Storage::disk('s3')->url($supplierRequest->user->company->logo) }}" />
                                @endif
                                <div class="text-center text-wrap">{{ $supplierRequest->user->company->name }}</div>
                            </div>
                        </flux:cell>
                        <flux:cell class="text-wrap">{{ $supplierRequest->required_product }}</flux:cell>
                        <flux:cell class="pr-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-fit">
                                    <x-supplier-request.state :$supplierRequest class="!items-center"/>
                                </div>
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-start space-y-1.5">
                                @foreach($supplierRequest->segments as $segment)
                                    <flux:badge size="sm" color="blue" class="!text-wrap">{{ $segment->name }}</flux:badge>
                                @endforeach
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-start space-y-1.5">
                                @foreach($supplierRequest->coverages as $coverage)
                                    <flux:badge size="sm" icon="map-pin" color="blue" class="!text-wrap">{{ $coverage->getCustomName() }}</flux:badge>
                                @endforeach
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-start space-y-1.5">
                                @foreach($supplierRequest->activities as $activity)
                                    <flux:badge size="sm" color="blue" class="!text-wrap">{{ $activity->description }}</flux:badge>
                                @endforeach
                        </flux:cell>
                        <flux:cell>
                            @if($supplierRequest->state == 'active')
                                @can('apply', $supplierRequest)
                                    <flux:button type="button" size="xs" variant="ghost" icon-trailing="paper-airplane"
                                                 x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', { id: {{ $supplierRequest->id }} })"
                                                 class="!bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800">
                                        {{ __('Apply') }}
                                    </flux:button>

                                @else
                                    <div class="flex flex-row items-center justify-center text-gray-600 bg-gray-200 rounded-xl w-fit mx-auto p-1.5">
                                        <x-icons.check-circle class="!size-5" />
                                        <div class="text-xs font-bold">{{ __('Applied') }}</div>
                                    </div>
                                @endcan
                            @endif
                        </flux:cell>
                    </flux:row>
                @empty
                    <flux:row>
                        <flux:cell colspan="7">
                            <flux:heading size="lg" class="flex justify-center items-center !text-[#336699]">{{ __('No results found.') }}</flux:heading>
                        </flux:cell>
                    </flux:row>
                @endforelse
                <livewire:supplier-home-suggestion  />
                </flux:rows>
            </flux:table>
            @if($supplierRequests->hasMorePages())
                <div x-data x-intersect="$wire.loadMore()"></div>
            @endif
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
