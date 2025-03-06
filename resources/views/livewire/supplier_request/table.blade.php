<div>
    <div class="relative overflow-x-auto shadow-xl rounded-lg px-4 pb-2 mt-3">
        <flux:table class="w-full" :paginate="$supplierRequests">
            <flux:columns class="bg-[#336699]">
                <flux:column class="hidden md:table-cell w-32">
                    <div class="flex justify-center w-full !text-white">{{ __('Publication') }}</div>
                </flux:column>
                <flux:column class="hidden md:table-cell w-44">
                    <div class="flex justify-center w-full !text-white">{{ __('State') }}</div>
                </flux:column>
                <flux:column class="hidden md:table-cell !text-white">{{ __('Segment') }}</flux:column>
                <flux:column class="hidden md:table-cell !text-white">{{ __('Coverage') }}</flux:column>
                <flux:column class="!text-white">{{ __('Product/Service') }}</flux:column>
                <flux:column class="w-20 md:w-24 !text-white">
                    <div class="hidden md:block">{{ __('Answers') }}</div></flux:column>
                <flux:column class="w-16"></flux:column>
            </flux:columns>
            <flux:rows>
            @foreach($supplierRequests as $i => $supplierRequest)
                <flux:row :key="$supplierRequest->id">
                    <flux:cell class="hidden md:table-cell">
                        <div class="flex justify-center text-xs">{{ $supplierRequest->created_at->format('d/m/Y') }}</div>
                    </flux:cell>
                    <flux:cell class="hidden md:table-cell">
                        <div class="mx-auto w-fit">
                            <x-supplier-request.state :$supplierRequest class="items-center"/>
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
                    <flux:cell class="!text-wrap">{{ $supplierRequest->required_product }}</flux:cell>
                    <flux:cell>
                        <div class="flex justify-center">
                            <flux:button :href="route('supplier-requests.show', $supplierRequest)" variant="ghost"
                                         x-on:click="loading = true"
                                         x-tooltip="{{ $supplierRequest->suggestions_count }} {{ __('Messages') }}"
                            >
                                <flux:icon.envelope/>
                                <div
                                    class="absolute top-0 right-1.5 h-4 w-4 rounded-full ring-2 ring-yellow-500 bg-[#f8d525]">
                                    <div class="font-bold text-center w-4 text-gray-700 text-xs">
                                        {{ $supplierRequest->suggestions_count > 99 ? '99' : $supplierRequest->suggestions_count }}
                                    </div>
                                </div>
                            </flux:button>
                        </div>
                    </flux:cell>
                    <flux:cell>
                        @if($supplierRequest->state == 'active')
                            <flux:dropdown>
                                <flux:button variant="ghost" icon="ellipsis-vertical"></flux:button>

                                <flux:menu>
                                    <flux:menu.item icon="pencil-square"
                                                    x-on:click="loading = true; $dispatch('show-edit-supplier-request-modal', {id: {{ $supplierRequest->id }}})"
                                    >
                                        {{ __('Edit') }}
                                    </flux:menu.item>

                                    <flux:menu.separator />

                                    <flux:menu.item icon="calendar-days"
                                                    x-on:click="loading = true; $dispatch('show-supplier-request-close-at-modal', {id: {{ $supplierRequest->id }}})"
                                    >
                                        {{ __('Closing date') }}
                                    </flux:menu.item>

                                    <flux:menu.separator />

                                    <flux:menu.item icon="flag"
                                                    x-on:click="loading = true; $dispatch('finish-supplier-request', {id: {{ $supplierRequest->id }}})"
                                    >
                                        {{ __('Finish') }}
                                    </flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        @elseif(!$supplierRequest->rated && $supplierRequest->suggestions()->count() > 0)
                            <flux:button :href="route('supplier-requests.rate', $supplierRequest)" variant="ghost"
                                         icon="star" class="!text-gray-400 hover:!text-yellow-400"
                                         x-tooltip="{{ __('Rate supplier') }}"
                                         x-on:click="loading = true"></flux:button>
                        @endif
                    </flux:cell>
                </flux:row>
            @endforeach
            <livewire:edit-supplier-request :coverages="$arrayCoverages" :segments="$arraySegments"/>
            <livewire:edit-supplier-request-close-date/>
            </flux:rows>
        </flux:table>
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
