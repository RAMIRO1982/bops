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
                {{ __('Supply of products and services to suppliers') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if($reminder)
                <div class="text-lg font-bold text-[#336699] mb-5 flex flex-row items-center">
                    <x-icons.arrow.down width="5"/>
                    <div>{{ __('Supply of products and services to suppliers') }}</div>
                </div>
            @endif
            <div class="flex">
                <div class="w-full">
                    <x-label for="catalog" value="{{ __('Catalog URL') }}"/>
                    <x-input id="catalog" name="catalog" wire:model="form4.catalog"
                             class="block mt-1 w-full"
                             />
                    <div>
                        @error('form4.catalog') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="md:flex mt-6">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="products" value="{{ __('Products and Services') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$products" :selected="$form4->products" name="products" />
                    <div>
                        @error('form4.products') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-6 md:mt-0">
                    <x-label for="clients" value="{{ __('Clients') }}" required="true"/>
                    <x-livewire-combobox-multiple :options="$clients" :selected="$form4->clients" name="clients" />
                    <div>
                        @error('form4.clients') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-8">
                <div class="w-full">
                    <x-label for="differential"
                             value="{{ __('Differential between the company and its competitors') }}"/>
                    <x-textarea id="differential" name="differential" wire:model="form4.differential"
                                class="block mt-1 w-full"  rows="4"/>
                    <div>
                        @error('form4.differential') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="video_link" value="{{ __('Video URL') }}"/>
                    <x-input id="video_link" name="video_link" wire:model="form4.video_link"
                             class="block mt-1 w-full"
                             />
                    <div>
                        @error('form4.video_link') <span class="text-red-500">{{ $message }}</span> @enderror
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
