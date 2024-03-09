<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Business needs') }}
        </x-slot>

        <x-slot name="content">
            <div class="flex mt-4 h-[100px]">
                <div class="w-1/2 mr-4">
                    <x-label for="business_challenges" value="{{ __('Business challenges and opportunities') }}"
                             required="true"/>
                    @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                        'options' => $businessChallenges,
                        'selected' => $form5->business_challenges,
                        'name' => 'business_challenges'
                    ])
                    <div>
                        @error('form5.business_challenges') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-1/2">
                    @if(auth()->user()->need->type == 'buyer')
                        <x-label for="purchasing_challenges"
                                 value="{{ __('Purchasing team challenges and opportunities') }}"
                                 required="true"/>
                        @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                            'options' => $purchasingChallenges,
                            'selected' => $form5->purchasing_challenges,
                            'name' => 'purchasing_challenges'
                        ])
                        <div>
                            @error('form5.purchasing_challenges') <span
                                class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <x-label for="sales_challenges"
                                 value="{{ __('Sales team challenges and opportunities') }}" required="true"/>
                        @include('livewire.partials.company.registration.livewire-combobox-multiple', [
                            'options' => $salesChallenges,
                            'selected' => $form5->sales_challenges,
                            'name' => 'sales_challenges'
                        ])
                        <div>
                            @error('form5.sales_challenges') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Next') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
