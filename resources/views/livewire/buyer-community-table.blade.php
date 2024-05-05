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
                    <div class="pt-2">
                        <button class="btn-copy-link" x-on:click="navigator.clipboard.writeText('{{ route('buyer-communities.index').'?request_numbers[0]='.$supplierRequest->id }}'); $dispatch('notify', { content: '{{ __('Link copied to clipboard.') }}', type: 'success'})" x-tooltip="{{ __('Copy link') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 24 24" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.5 16.5L19.5 4.5L18.75 3.75H9L8.25 4.5L8.25 7.5L5.25 7.5L4.5 8.25V20.25L5.25 21H15L15.75 20.25V17.25H18.75L19.5 16.5ZM15.75 15.75L15.75 8.25L15 7.5L9.75 7.5V5.25L18 5.25V15.75H15.75ZM6 9L14.25 9L14.25 19.5L6 19.5L6 9Z" fill="#080341"/>
                            </svg>
                        </button>
                    </div>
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
