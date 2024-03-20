<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            @if(auth()->user()->need->type == 'seller')
                {{ __('Supply of products and services to suppliers') }}
            @else
                {{ __('Demand for Products and Services') }}
            @endif
        </x-slot>

        <x-slot name="content">
            @if(auth()->user()->need->type == 'seller')
                <div class="flex">
                    <div class="w-full">
                        <x-label for="catalog" value="{{ __('Catalog URL') }}"/>
                        <x-input id="catalog" name="catalog" wire:model.blur="form4.catalog"
                                 class="block mt-1 w-full"
                                 wire:change.debounce.500ms="storeField"/>
                        <div>
                            @error('form4.catalog') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @else
                <div class="flex">
                    <div class="w-1/2 mr-4">
                        <x-label for="purchasing_segments" value="{{ __('Purchasing Segments') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$purchasingSegments" name="purchasing-segments"
                                                      :selected="$form4->purchasing_segments" />
                        <div>
                            @error('form4.purchasing_segments') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->need->type == 'seller')
                <div class="flex mt-6">
                    <div class="w-1/2 mr-4">
                        <x-label for="products" value="{{ __('Products and Services') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$products" :selected="$form4->products"
                                                      name="products"/>
                        <div>
                            @error('form4.products') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="w-1/2">
                        <x-label for="clients" value="{{ __('Clients') }}" required="true"/>
                        <x-livewire-combobox-multiple :options="$clients" :selected="$form4->clients" name="clients"/>
                        <div>
                            @error('form4.clients') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif
            @if(auth()->user()->need->type == 'seller')
                <div class="flex mt-8">
                    <div class="w-full">
                        <x-label for="differential"
                                 value="{{ __('Differential between the company and its competitors ') }}"/>
                        <x-textarea id="differential" name="differential" wire:model.blur="form4.differential"
                                    class="block mt-1 w-full" wire:change.debounce.500ms="storeField" rows="4"/>
                        <div>
                            @error('form4.differential') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif
            @if(auth()->user()->need->type == 'seller')
                <div class="flex mt-6">
                    <div class="w-full">
                        <x-label for="video_link" value="{{ __('Video URL') }}"/>
                        <x-input id="video_link" name="video_link" wire:model.blur="form4.video_link"
                                 class="block mt-1 w-full"
                                 wire:change.debounce.500ms="storeField"/>
                        <div>
                            @error('form4.video_link') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif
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
