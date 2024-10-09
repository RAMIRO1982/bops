<div>
    <x-dialog-modal wire:model.live="showModal" max-width="3xl">
        <x-slot name="title">
            @if($completed)
                <flux:heading size="xl" class="!text-[#336699]">
                    {{ __('Your profile has been completed!') }}
                </flux:heading>
            @else
                @if($reminder)
                    <x-registration.reminder/>
                @else
                    <x-registration.form6-heading/>
                @endif
            @endif
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @if(!$completed)
                    @if($reminder)
                        <div class="flex flex-row items-center">
                            <flux:icon.chevron-down class="!text-[#336699]"/>
                            <x-registration.form6-heading/>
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
                        <flux:heading size="lg" class="!text-[#336699]">{{ __('Thanks for your support.') }}</flux:heading>
                        <flux:subheading class="!text-[#336699] !text-center">{{ __('If you want to update your information or your company\'s, you can do so by clicking your username at the top right corner and selecting "Profile".') }}</flux:subheading>
                    </div>
                @endif
            </div>
        </x-slot>

        <x-slot name="footer">
            @if(!$completed)
                <x-secondary-button type="button" x-on:click="show = false; $dispatch('remind-me-later')" wire:loading.attr="disabled">
                    {{ __('Remind me later') }}
                </x-secondary-button>

                <x-button type="button" class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Finish') }}
                    <div wire:loading wire:target="save" class="ml-1">
                        <x-icons.spinner class="!w-4"/>
                    </div>
                </x-button>
            @else
                <x-secondary-button type="button" x-on:click="show = false" wire:loading.attr="disabled">
                    {{ __('Close') }}
                </x-secondary-button>

                <x-button type="button" class="ml-4" href="{{ route('profile.show') }}">{{ __('Go to profile') }}</x-button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
