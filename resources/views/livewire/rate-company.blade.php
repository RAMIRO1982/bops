<div>
    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6 bg-cyan-100">
        <div class="space-y-2">
            <flux:heading size="lg" class="!text-[#336699]">
                {{ $suggestedCompany ? __('Thanks for your recommendation!') : __('Rate the company') }}
            </flux:heading>
            <flux:separator/>
        </div>

        <div class="space-y-6">
            @if($suggestedCompany)
                <div>
                    <flux:heading size="lg" class="!text-[#336699]">{{ __('Your experience matters:') }}</flux:heading>
                    <flux:subheading class="!text-[#336699]">
                        {{ __('Rate') }} <span class="font-bold">{{ $this->form->company->name }}</span> {{ __('and help the buying community make informed decisions!') }}
                    </flux:subheading>
                </div>
            @endif

            <!-- RATINGS -->
            <div class="flex flex-col items-center justify-center space-y-4">

                @foreach($elementsToRate as $formName => $heading)
                    <div class="flex flex-row items-center justify-between w-96 space-x-4">
                        <flux:heading>{{ __($heading) }}</flux:heading>
                        <div class="flex flex-row items-center" x-data="{ {{ $formName }}: 0 }">
                            <flux:subheading class="mr-1 font-bold" x-text="{{ $formName }}"></flux:subheading>
                            @for($rating = 0; $rating < 5; $rating++)
                                @php
                                    $starColor = ($form->$formName - $rating) >= 1 ? '#f7da47' : 'none';
                                    $checked = ($form->$formName - $rating) >= 1 ? 'true' : 'false';
                                @endphp
                                <span x-data x-on:click="{{ $formName }} = {{ $rating + 1 }}">
                                    <input wire:model.live="form.{{ $formName }}" type="radio"
                                           x-ref="ratingInput" name="{{ $formName }}" class="hidden"
                                           value="{{ $rating + 1 }}"/>
                                    <x-full-star :$starColor :$rating :$checked :userRating="false" :active="true"
                                                 starBorderColor='#938d13' @click="$refs.ratingInput.click()"
                                                 class="cursor-pointer"/>
                                </span>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>

            <flux:input wire:model="form.product_service_description" :badge="__('Required')"
                        :label="__('What product or service did you purchase from the company?')"/>

            <flux:textarea wire:model="form.comments" :label="__('Enter a review of the company')" rows="2" />
        </div>

        <div class="flex flex-row justify-end space-x-4">
            <x-secondary-button type="button" x-on:click="$wire.showModal = false">
                {{ __('Close') }}
            </x-secondary-button>

            <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                {{ __('Submit rating') }}
            </x-button>
        </div>
    </flux:modal>
</div>
