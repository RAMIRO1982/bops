<div>
    <x-dialog-modal wire:model.live="showModal" class="bg-cyan-100" maxWidth="3xl">
        <x-slot name="content">
            <div class="container -mt-4">

                <!-- RATINGS -->
                <div class="flex justify-between space-x-20">

                    <!-- OVERALL RATING -->
                    <div class="flex flex-col">
                        @if(isset($company))
                            <div class="flex justify-center">
                                <livewire:company-rating :$company :static="true" widget="big"/></div>
                            @if(auth()->check() && auth()->user()->need->type == 'buyer' && !auth()->user()->leftReview($company->id))
                                <div class="hidden md:flex justify-center items-center mt-4">
                                    <x-button type="button" x-data
                                              x-on:click="$dispatch('close-company-reviews-modal'); $dispatch('rate-company', {companyId: {{ $company->id }}})"
                                              class="!px-1.5">{{ __('Enter supplier rating') }}</x-button>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- INDIVIDUAL RATINGS -->
                    <div class="hidden md:block text-[#336699] text-base font-bold space-y-3">
                        @if(isset($company))
                            <div class="flex justify-between items-center space-x-8">
                                <div>{{ __('Product/service compliance with requirements') }}</div>
                                <div>
                                    <livewire:company-rating :$company :static="true" type="product_service"/>
                                </div>
                            </div>
                            <div class="flex justify-between items-center space-x-8">
                                <div>{{__('On-time delivery')}}</div>
                                <div>
                                    <livewire:company-rating :$company :static="true" type="punctuality"/>
                                </div>
                            </div>
                            <div class="flex justify-between items-center space-x-8">
                                <div>{{ __('Clear communication') }}</div>
                                <div>
                                    <livewire:company-rating :$company :static="true" type="communication"/>
                                </div>
                            </div>
                            <div class="flex justify-between items-center space-x-8">
                                <div>{{ __('Value for money') }}</div>
                                <div>
                                    <livewire:company-rating :$company :static="true" type="value_for_money"/>
                                </div>
                            </div>
                            <div class="flex justify-between items-center space-x-8">
                                <div>{{ __('Customer support') }}</div>
                                <div>
                                    <livewire:company-rating :$company :static="true" type="customer_support"/>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- REVIEWS -->
                @if(count($reviews))
                    <div class="reviews mt-3 max-h-45vh overflow-y-hidden border-t-2 border-[#336699]">
                        @foreach($reviews as $review)
                            <div class="border-t border-gray-200 py-4" wire:key="$review->id">
                                <x-user-post-signature :post="$review" :email="false" :$company/>
                                <div class="mt-2 text-xs text-[#336699]">
                                    <span
                                        class="font-bold">{{ __('Product/service purchased') }}:</span> {{ $review->product_service_description }}
                                </div>
                                @if(!empty($review->comments))
                                    <div class="mt-1 text-xs text-[#336699]">
                                        <span class="font-bold">{{ __('Comments') }}:</span> {{ $review->comments }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        @if($reviews !== [] && $reviews->hasMorePages())
                            <div x-data="" x-intersect="$wire.loadMore()">&nbsp;</div>
                        @endif
                        <div wire:loading>
                            <x-icons.spinner width="8" height="8"/>
                        </div>
                    </div>
                @endif
            </div>
        </x-slot>
    </x-dialog-modal>
</div>
