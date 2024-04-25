<div>
    <svg viewBox="0 0 512 512" class="w-8 h-8 cursor-pointer" x-data="{}" x-tooltip="{{ __('Request details') }}" wire:click="openModal">
        <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="Combined-Shape" class="fill-gray-700" transform="translate(64.000000, 64.000000)">
                <path d="M384,64 L384,384 L64,384 L64,64 L384,64 Z M341.333333,106.666667 L106.666667,106.666667 L106.666667,341.333333 L341.333333,341.333333 L341.333333,106.666667 Z M320,1.42108547e-14 L320,42.6666667 L42.666,42.666 L42.6666667,320 L1.42108547e-14,320 L1.42108547e-14,1.42108547e-14 L320,1.42108547e-14 Z M298.666667,234.666667 L298.666667,277.333333 L149.333333,277.333333 L149.333333,234.666667 L298.666667,234.666667 Z M298.666667,149.333333 L298.666667,192 L149.333333,192 L149.333333,149.333333 L298.666667,149.333333 Z">

                </path>
            </g>
        </g>
    </svg>
    <x-dialog-modal :id="$supplierRequest->id" wire:model.live="showModal">
        <x-slot name="title">{{ __('Apply to the request') }}</x-slot>

        <x-slot name="content">
            <!-- Supplier request -->
            <div class="bg-white p-4 rounded-md border shadow mb-5 text-left">
                <div class="flex items-center mb-1">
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
                <p class="text-gray-800 text-sm font-bold mt-4">
                    {{ $supplierRequest->required_product }}
                    @if($supplierRequest->coverages->count() > 0)
                        {{ __('in') }}
                        @php
                            $supplierRequest->coverages->each(function ($coverage, $key) {
                                if ($key > 0) {
                                    echo ', ';
                                }
                                echo $coverage->getCustomName();
                            });
                        @endphp
                    @endif
                </p>
                <p class="text-gray-700 mt-3">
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
            </div>
            @if(isset($successMessage))
                <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
            @endif
            <div class="flex">
                <div class="w-1/2 mr-4">
                    <x-label for="company" value="{{ __('Company') }}" required="true"/>
                    <x-input id="company" name="company" wire:model.blur="form.company" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.company') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="phone" value="{{ __('Phone') }}" required="true"/>
                    <x-input id="phone" name="phone" wire:model.blur="form.phone" autocomplete="off"
                             class="block mt-1 w-full"/>
                    <div>
                        @error('form.phone') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-1/2 mr-4">
                    <x-label for="email" value="{{ __('Contact mail') }}" required="true" help="{{ __('You must enter your corporate email') }}"/>
                    <x-input id="email" name="email" wire:model.blur="form.email" class="block mt-1 w-full"/>
                    <div>
                        @error('form.email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    <x-label for="website" value="{!! __('Website') !!}"/>
                    <x-input id="website" name="website" wire:model.blur="form.website" class="block mt-1 w-full"/>
                    <div>
                        @error('form.website') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}"/>
                    <x-textarea id="description" name="description" wire:model.blur="form.description"
                                class="block mt-1 w-full" rows="2"/>
                    <div>
                        @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('hide-supplier-suggestion-modal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send Suggestion') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
