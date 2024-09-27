<div>
    <x-dialog-modal wire:model.live="showModal">
        @if(!$completed)
            <x-slot name="title">
                @if($reminder)
                    <div class="font-bold">
                        @if(auth()->user()->isBuyer())
                            {{ __('Make your searches more efficient!') }}
                        @else
                            {{ __('Increase your sales opportunities!') }}
                        @endif
                    </div>
                    <div class="text-xs text-[#336699] -mt-1">
                        @if(auth()->user()->isBuyer())
                            {{ __('A little more information will allow us to provide more relevant data and connections.') }}
                        @else
                            {{ __('A little more information will allow you to stand out and be contacted easily.') }}
                        @endif
                        {{ __('It will only take you a few minutes.') }}
                    </div>
                @else
                    {{ __('Company Logo') }}
                @endif
            </x-slot>
        @endif

        <x-slot name="content">
            <div class="space-y-6">
                @if(!$completed)
                    @if($reminder)
                        <div class="text-lg font-bold text-[#336699] flex flex-row items-center">
                            <x-icons.arrow.down width="5"/>
                            <div>{{ __('Company Logo') }}</div>
                        </div>
                    @endif
                    <div class="w-1/2">
                        @if ($logo)
                            @error('logo') @else <img src="{{ $logo->temporaryUrl() }}" alt="logo" class="h-24 mb-4"/> @enderror
                        @elseif($company->logo)
                            <img src="{{ Storage::disk('s3')->url($company->logo)  }}" alt="logo" class="h-24 mb-4"/>
                        @endif

                        <input type="file" wire:model="logo"/>
                        <div wire:loading wire:target="logo">
                            {{ __('Uploading...') }}
                            <x-icons.spinner class="!w-5" />
                        </div>
                        <div>
                            @error('logo') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="flex flex-row items-center"><b class="text-red-500">*{{ __('Accepted formats:') }}</b>&nbsp;&nbsp;jpg, jpeg, png, gif</div>
                @else
                    <div class="flex flex-col justify-center items-center">
                        <div class="text-3xl font-bold text-[#336699] mb-2 text-center">
                            {{ __('Your profile has been completed!') }}
                        </div>
                        <div class="text-xl font-extrabold text-[#336699] mb-5 text-center">{{ __('Thanks for your support.') }}</div>
                        <div class="text-[#336699] text-base">
                            <p class="text-[#336699] mb-5 text-center">{{ __('If you want to update your information or your company\'s, you can do so by clicking your username at the top right corner and selecting "Profile".') }}</p>
                        </div>
                        <x-button class="w-fit !text-sm" x-on:click="document.location='{{ route('profile.show') }}'">{{ __('Go to profile') }}</x-button>
                    </div>
                @endif
            </div>
        </x-slot>

        @if(!$completed)
            <x-slot name="footer">
                <x-secondary-button x-on:click="show = false; $dispatch('remind-me-later')" wire:loading.attr="disabled">
                    {{ __('Remind me later') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Finish') }}
                    <div wire:loading wire:target="save" class="ml-1">
                        <x-icons.spinner class="!w-4"/>
                    </div>
                </x-button>
            </x-slot>
        @endif
    </x-dialog-modal>
</div>
