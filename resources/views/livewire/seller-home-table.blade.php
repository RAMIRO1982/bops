<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg px-4 pb-2">
            <flux:table class="w-full" :paginate="$supplierRequests">
                <flux:columns class="!bg-[#336699]">
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Company') }}</div>
                    </flux:column>
                    <flux:column class="!text-white">
                        <div class="flex justify-center w-full">{{ __('Product/Service') }}</div>
                    </flux:column>
                    <flux:column class="!text-white">
                        <div class="flex justify-center w-full">{{ __('State') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Segment') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Coverage') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Activity') }}</div>
                    </flux:column>
                    <flux:column class="!w-28"></flux:column>
                </flux:columns>
                <flux:rows>
                @forelse($supplierRequests as $i => $supplierRequest)
                    <flux:row wire:key="{{ $supplierRequest->id }}">
                        <flux:cell class="hidden md:table-cell text-center">
                            <flux:heading class="text-pretty text-center">
                                {{ $supplierRequest->user->company->name }}
                            </flux:heading>
                        </flux:cell>
                        <flux:cell class="text-pretty">{{ $supplierRequest->required_product }}</flux:cell>
                        <flux:cell class="text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-fit">
                                    <x-supplier-request.state :$supplierRequest class="!items-center"/>
                                </div>
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-center space-y-1.5">
                                @foreach($supplierRequest->segments as $segment)
                                    <flux:badge size="sm" color="blue" class="!text-wrap">{{ $segment->name }}</flux:badge>
                                @endforeach
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-center space-y-1.5">
                                @foreach($supplierRequest->coverages as $coverage)
                                    <flux:badge size="sm" icon="map-pin" color="blue" class="!text-wrap">{{ $coverage->getCustomName() }}</flux:badge>
                                @endforeach
                            </div>
                        </flux:cell>
                        <flux:cell class="hidden md:table-cell">
                            <div class="flex flex-col justify-center items-center space-y-1.5">
                                @foreach($supplierRequest->activities as $activity)
                                    <flux:badge size="sm" color="blue" class="!text-wrap">{{ $activity->description }}</flux:badge>
                                @endforeach
                        </flux:cell>
                        <flux:cell>
                            <div class="flex flex-col items-center justify-center space-y-1">
                                @if($supplierRequest->state == 'active')
                                    @can('apply', $supplierRequest)
                                        <flux:button :href="route('seller-suggestion', $supplierRequest)" size="sm"
                                                     variant="ghost" icon-trailing="paper-airplane"
                                                     x-on:click="loading = true"
                                                     class="!bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800">
                                            {{ __('Apply') }}
                                        </flux:button>
                                    @else
                                        <flux:badge icon-trailing="check-circle" size="sm">{{ __('Applied') }}</flux:badge>
                                    @endcan
                                    <x-share-buttons :message="__('Check out this supplier request in BOPS')"
                                                     :shortUrl="$supplierRequest->sellerCommunityShortUrl->default_short_url"/>
                                @endif
                            </div>
                        </flux:cell>
                    </flux:row>
                @empty
                    <flux:row>
                        <flux:cell colspan="7">
                            <flux:heading size="lg" class="flex justify-center items-center !text-[#336699]">{{ __('No results found.') }}</flux:heading>
                        </flux:cell>
                    </flux:row>
                @endforelse
                </flux:rows>
            </flux:table>
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
