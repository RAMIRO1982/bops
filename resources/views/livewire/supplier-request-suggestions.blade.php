<div>
    <button type="button" wire:click="openModal"
            class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-gray-800 bg-gray-300 hover:bg-gray-400 rounded-lg">
        Messages
        <span
            class="inline-flex items-center justify-center w-4 h-4 ms-2 text-xs font-semibold text-gray-800 bg-white rounded-full">
            {{ $supplierRequest->suggestions->count() }}
        </span>
    </button>
    <x-dialog-modal :id="$supplierRequest->id" wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex justify-end">
                <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6 m-2 cursor-pointer" wire:click="hideModal">
                    <g clip-path="url(#clip0_429_11081)">
                        <circle cx="12" cy="11.9999" r="9" stroke="#292929" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 10.0001L10 14.0001" stroke="#292929" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 10.0001L14 14.0001" stroke="#292929" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_429_11081">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>

            </div>
        </x-slot>

        <x-slot name="content">
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <p class="text-lg text-gray-600 font-bold text-center mb-3 bg-gray-300">{{ __('Request Details') }}</p>
                    <div class="border-r pr-2 text-left overflow-y-auto h-96">
                        <p class="text-base text-gray-600 font-bold text-center mt-2">{{ auth()->user()->name }}
                            - {{ auth()->user()->company->name }}</p>
                        <ul class="list-disc mt-3 space-y-3 pl-5">
                            @if(!empty($supplierRequest->required_product))
                                <li>{{ __('Product/Service') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->required_product }}</span></li>
                            @endif
                            @if($supplierRequest->coverages->count() > 0)
                                <li>{{ __('Coverage') }}:<span
                                        class="font-bold ml-1">{{ implode(', ', $supplierRequest->coverages->map(fn($coverage) => ['name' => $coverage->coverageable->name ])->pluck('name')->toArray()) }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->purchase_email))
                                <li>{{ __('Email') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->purchase_email }}</span></li>
                            @endif
                            @if($supplierRequest->activities->count() > 0)
                                <li>{{ __('Supplier activities') }}:<span
                                        class="font-bold ml-1">{{ implode(', ', $supplierRequest->activities->map(fn($activity) => ['name' => $activity->description ])->pluck('name')->toArray()) }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]))
                                <li>{{ __('Kind of search') }}:<span
                                        class="font-bold ml-1">{{ \App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type] }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->description))
                                <li>{{ __('Description') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->description }}</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="text-left">
                    <p class="text-lg text-gray-600 font-bold text-center mb-3 bg-gray-300">{{ __('Supplier information') }}</p>
                    <div class="overflow-y-auto h-96 overflow-x-clip">
                        @foreach($suggestions as $suggestion)
                            <ul class="list-disc mt-3 space-y-3 pl-5">
                                @if(!empty($suggestion->company))
                                    <li>{{ __('Company') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->company }}</span></li>
                                @endif
                                @if(!empty($suggestion->email))
                                    <li>{{ __('Email') }}:<span class="font-bold ml-1">{{ $suggestion->email }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->phone))
                                    <li>{{ __('Phone') }}:<span class="font-bold ml-1">{{ $suggestion->phone }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->known) && isset(\App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known]))
                                    <li>{{ __('How did you know it?') }}:<span
                                            class="font-bold ml-1">{{ \App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known] }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->website))
                                    <li>{{ __('Website') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->website }}</span></li>
                                @endif
                                @if(!empty($suggestion->description))
                                    <li>{{ __('Description') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->description }}</span></li>
                                @endif
                                <div class="mt-3">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Suggested By') }}</p>
                                    <div class="flex items">
                                        <div class="flex items">
                                            <img src="{{ $suggestion->user->profile_photo_url }}"
                                                 class="w-8 h-8 rounded-full object-cover"
                                                 alt="{{ $suggestion->user->name }}">
                                            <div class="ml-2">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $suggestion->user->name }}
                                                    - {{ $suggestion->user->company->name }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $suggestion->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </ul>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <div class="w-80">{{ $suggestions->links() }}</div>
        </x-slot>
    </x-dialog-modal>
</div>
