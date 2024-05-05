<div>
    <!-- Post List -->
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <!-- Sample Post -->
            <div class="bg-white p-4 rounded-md shadow" wire:key="{{$supplierRequest->id}}">
                <div class="flex items-center mb-2">
                    <img src="{{ $supplierRequest->user->profile_photo_url }}"
                         alt="{{ $supplierRequest->user->name }}" class="rounded-full mr-2 w-10 h-10">
                    <div>
                        <h2 class="font-bold text-base">{{ $supplierRequest->user->name }} <span class="font-thin text-xs">{{ '<'.$supplierRequest->user->email.'>' }}</span></h2>
                        <p class="text-xs text-gray-500">
                            <span>{{ $supplierRequest->user->company->name }}</span>
                            @if(isset($supplierRequest->user->department))
                                <span class="ml-1 mr-1">|</span>{{ $supplierRequest->user->department->name }}
                            @endif
                            @if(isset($supplierRequest->user->position))
                                <span class="ml-1 mr-1">|</span>{{ $supplierRequest->user->position->name }}
                            @endif
                            <span class="ml-1 mr-1">|</span>{{ $supplierRequest->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @php
                    $supplierRequest->segments->each(function ($segment) {
                        echo '<span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300">' . $segment->name . '</span>';
                    });
                    $supplierRequest->activities->each(function ($activity) {
                        echo '<span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300">' . $activity->description . '</span>';
                    });
                @endphp
                <p class="text-gray-800 font-medium mt-4">
                    {{ $supplierRequest->required_product }}
                    @if($supplierRequest->coverages->count() > 0)
                        {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
                    @endif
                </p>
                <p class="text-gray-700 mt-2">
                    @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]))
                        @if($supplierRequest->request_type == 'urgent_purchase')
                            <x-danger-pill>{{ __(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]) }}</x-danger-pill>
                        @endif
                        @if($supplierRequest->request_type == 'priority_purchase')
                            <x-warning-pill>{{ __(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]) }}</x-warning-pill>
                        @endif
                        @if(!in_array($supplierRequest->request_type, ['urgent_purchase', 'priority_purchase']))
                            <x-info-pill>{{ __(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]) }}</x-info-pill>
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
