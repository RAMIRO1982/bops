<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            @if($reminder)
                <div class="font-bold">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('Make your searches more efficient!') }}
                    @else
                        {{ __('Increase your sales opportunities!') }}
                    @endif
                </div>
                <div class="text-xs text-[#336699] -mt-1">
                    @if(auth()->user()->need->type == 'buyer')
                        {{ __('A little more information will allow us to provide more relevant data and connections.') }}
                    @else
                        {{ __('A little more information will allow you to stand out and be contacted easily.') }}
                    @endif
                    {{ __('It will only take you a few minutes.') }}
                </div>
            @else
                {{ __('Location and Coverage') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if($reminder)
                <div class="text-lg font-bold text-[#336699] mb-5 flex flex-row items-center">
                    <x-icons.arrow.down width="5"/>
                    <div>{{ __('Location and Coverage') }}</div>
                </div>
            @endif

            <div class="flex">
                <div class="w-full">
                    <x-label for="address" value="{{ __('Company main address') }}"/>
                    <x-input id="address" name="address" wire:model="form3.address" class="block mt-1 w-full"/>
                    <div>
                        @error('form3.address') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-6 mb-3">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="locations" value="{{ __('Location') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$locations" :selected="$form3->locations" name="locations"/>
                    <div>
                        @error('form3.locations') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full mt-6 md:mt-0 md:w-1/2">
                    <x-label for="coverages" value="{{ __('Coverage') }}"
                             :required="auth()->user()->need->type == 'seller'"/>
                    @php
                        $arrayCoverages = $coverages
                            ->map(function ($coverage) {
                                return [
                                    'id' => $coverage->id,
                                    'name' => $coverage->getCustomName(),
                                ];
                            });
                    @endphp
                    <x-livewire-combobox-multiple :options="$arrayCoverages" :selected="$form3->coverages" name="coverages"/>
                    <div>
                        @error('form3.coverages') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Next') }}
                <div wire:loading wire:target="save" class="ml-1">
                    <x-icons.spinner width="4" height="4"/>
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
