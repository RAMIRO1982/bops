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
                                <div class="flex justify-center items-center mt-4">
                                    <x-button type="button" x-data
                                              x-on:click="$dispatch('close-company-reviews-modal'); $dispatch('rate-company', {companyId: {{ $company->id }}})"
                                              class="!px-1.5">{{ __('Enter supplier rating') }}</x-button>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- INDIVIDUAL RATINGS -->
                    <div class="text-[#336699] text-base font-bold space-y-3">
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
                @endif
            </div>
        </x-slot>
    </x-dialog-modal>
</div>
