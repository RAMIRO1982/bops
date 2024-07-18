<div>
    <x-dialog-modal wire:model.live="showModal" class="bg-cyan-100">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                @if($suggestedCompany)
                    <p>{{ __('Thanks for your recommendation!')}}</p>
                @else
                    <p>{{ __('Rate the company')}}</p>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 36 36"
                     fill="#f7da47" class="w-7 h-7 mb-1" preserveAspectRatio="xMidYMid meet"
                >
                    <path class=" clr-i-solid clr-i-solid-path-1"
                          d="M34,16.78a2.22,2.22,0,0,0-1.29-4l-9-.34a.23.23,0,0,1-.2-.15L20.4,3.89a2.22,2.22,0,0,0-4.17,0l-3.1,8.43a.23.23,0,0,1-.2.15l-9,.34a2.22,2.22,0,0,0-1.29,4l7.06,5.55a.23.23,0,0,1,.08.24L7.35,31.21a2.22,2.22,0,0,0,3.38,2.45l7.46-5a.22.22,0,0,1,.25,0l7.46,5a2.2,2.2,0,0,0,2.55,0,2.2,2.2,0,0,0,.83-2.4l-2.45-8.64a.22.22,0,0,1,.08-.24Z"
                          stroke="#938d13" stroke-width="2"/>
                    <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
                </svg>
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="container">

                @if($suggestedCompany)
                    <div class="text-[#336699] mb-4">{{ __('Your experience matters: Rate') }} <b>{{ $this->form->company->name }}</b> {{ __('and help the buying community make informed decisions!') }}</div>
                @endif

                <!-- RATINGS -->
                <div class="flex flex-col mx-24 space-y-4">

                    <!-- Product/service compliance with requirements -->
                    <div class="flex justify-between gap-10">
                        <div class="text-[#336699] text-base font-bold">{{ __('Product/service compliance with requirements') }}</div>
                        <div class="flex flex-row items-center font-bold" x-data="{ product_service_rating: 0 }">
                            <div class="mr-1" x-text="product_service_rating"></div>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->product_service_rating - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->product_service_rating - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-on:click="product_service_rating = {{ $rating + 1 }}" x-data="{}">
                                    <input wire:model.live="form.product_service_rating" type="radio"
                                           x-ref="ratingInput" name="product_service_rating" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>

                    <!-- On-time delivery -->
                    <div class="flex justify-between">
                        <div class="text-[#336699] text-base font-bold">{{ __('On-time delivery') }}</div>
                        <div class="flex flex-row items-center font-bold" x-data="{ punctuality: 0 }">
                            <div class="mr-1" x-text="punctuality"></div>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->punctuality - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->punctuality - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-on:click="punctuality = {{ $rating + 1 }}" x-data="{}">
                                    <input wire:model.live="form.punctuality" type="radio"
                                           x-ref="ratingInput" name="punctuality" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>

                    <!-- Clear communication -->
                    <div class="flex justify-between">
                        <div class="text-[#336699] text-base font-bold">{{ __('Clear communication') }}</div>
                        <div class="flex flex-row items-center font-bold" x-data="{ communication: 0 }">
                            <div class="mr-1" x-text="communication"></div>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->communication - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->communication - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-on:click="communication = {{ $rating + 1 }}" x-data="{}">
                                    <input wire:model.live="form.communication" type="radio"
                                           x-ref="ratingInput" name="communication" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>

                    <!-- Value for money -->
                    <div class="flex justify-between space-x-12">
                        <div class="text-[#336699] text-base font-bold">{{ __('Value for money') }}</div>
                        <div class="flex flex-row items-center font-bold" x-data="{ value_for_money: 0 }">
                            <div class="mr-1" x-text="value_for_money"></div>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->value_for_money - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->value_for_money - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-on:click="value_for_money = {{ $rating + 1 }}" x-data="{}">
                                    <input wire:model.live="form.value_for_money" type="radio"
                                           x-ref="ratingInput" name="value_for_money" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>

                    <!-- Customer support -->
                    <div class="flex justify-between space-x-12">
                        <div class="text-[#336699] text-base font-bold">{{ __('Customer support') }}</div>
                        <div class="flex flex-row items-center font-bold" x-data="{ customer_support: 0 }">
                            <div class="mr-1" x-text="customer_support"></div>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->customer_support - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->customer_support - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-on:click="customer_support = {{ $rating + 1 }}" x-data="{}">
                                    <input wire:model.live="form.customer_support" type="radio"
                                           x-ref="ratingInput" name="customer_support" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="mt-10">
                    <x-label for="form.product_service_description"
                             :value="__('What product or service did you purchase from the company?')"
                             class="!text-base font-bold" required="true"/>

                    <x-input id="form.product_service_description" class="block mt-1 w-full"
                             type="text" wire:model="form.product_service_description"/>
                    <div>
                        @error('form.product_service_description')
                        <span class="text-red-500">{{ __($message) }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <x-label for="form.comments"
                             :value="__('Enter a review of the company')" class="!text-base font-bold"/>

                    <x-textarea id="form.comments" class="block mt-1 w-full"
                                type="text" wire:model="form.comments"/>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button x-on:click="show = false">
                {{ __('Close') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Submit rating') }}
                <div wire:loading wire:target="save">
                    <svg aria-hidden="true"
                         class="inline w-4 h-4 text-gray-200 animate-spin fill-blue-600 ml-1"
                         viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"/>
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill"/>
                    </svg>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
