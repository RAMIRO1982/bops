<div>
    <!-- Post List -->
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <!-- Sample Post -->
            <div class="bg-white p-4 rounded-md shadow" wire:key="{{$supplierRequest->id}}">
                <x-user-post-signature :post="$supplierRequest"/>
                <div class="flex flex-wrap items-center justify-left mt-2">
                    @foreach($supplierRequest->segments as $segment)
                        <x-primary-pill>{{ $segment->name }}</x-primary-pill>
                    @endforeach
                    @foreach($supplierRequest->activities as $activity)
                        <x-primary-pill>{{ $activity->description }}</x-primary-pill>
                    @endforeach
                </div>
                <p class="text-gray-800 text-xs md:text-base font-semibold mt-3">
                    {{ $supplierRequest->required_product }}
                    @if($supplierRequest->coverages->count() > 0)
                        {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
                    @endif
                </p>
                <p class="text-gray-700 mt-2 text-xs md:text-base">
                    @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
                        @if($supplierRequest->request_type == 'urgent_purchase')
                            <x-danger-pill>{{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}</x-danger-pill>
                        @endif
                        @if($supplierRequest->request_type == 'priority_purchase')
                            <x-warning-pill>{{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}</x-warning-pill>
                        @endif
                        @if(!in_array($supplierRequest->request_type, ['urgent_purchase', 'priority_purchase']))
                            <x-info-pill>{{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}</x-info-pill>
                        @endif
                    @endif
                    {{ $supplierRequest->description }}
                </p>
                <div class="flex items-center justify-between mt-5">
                    <livewire:buyer-community-suggestion :supplierRequest="$supplierRequest" :key="$supplierRequest->id" />
                    <x-share-buttons :message="__('Hey! check out this sales opportunity on BOPS')" :link="route('buyer-communities.index').'?request_numbers[0]='.$supplierRequest->id"/>
                </div>
            </div>
        @empty
            <div class="bg-white p-4 rounded-md shadow text-center">
                <p class="text-gray-800 font-medium">{{ __('No results found.') }}</p>
            </div>
        @endforelse
        @if($supplierRequests->hasMorePages())
            <div x-data="" x-intersect="$wire.loadMore()"></div>
        @endif
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
