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
                        <h2 class="font-bold">{{ $supplierRequest->user->name }}</h2>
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
                        {{ __('in') }}
                        @php
                            $supplierRequest->coverages->each(function ($coverage, $key) {
                                if ($key > 0) {
                                    echo ', ';
                                }
                                if ($coverage->coverage_type == \App\Models\City::class) {
                                    echo $coverage->coverageable->getNameWithCountry();
                                } else {
                                    echo $coverage->coverageable->name;
                                }
                            });
                        @endphp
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
                <livewire:buyer-community-suggestion :supplierRequest="$supplierRequest" :key="$supplierRequest->id" />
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
        <div class="w-full h-full fixed top-0 left-0 bg-black opacity-50 z-50">
            <div class="flex justify-center items-center mt-[50vh]">
                <svg aria-hidden="true"
                     class="inline w-8 h-8 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                     viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                        fill="currentColor"/>
                    <path
                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                        fill="currentFill"/>
                </svg>
            </div>
        </div>
    </div>
</div>
