<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Company Logo') }}
        </x-slot>

        <x-slot name="content">
            <div class="flex mt-4">
                <div class="w-1/2 mr-4">
                    {{--                    @if ($logo)--}}
                    {{--                        <img src="{{ $logo->temporaryUrl() }}" alt="logo" class="w-72"/>--}}
                    {{--                    @elseif($company->logo)--}}
                    {{--                        <img src="{{ Storage::disk('s3')->url($company->logo)  }}" alt="logo" class="w-72"/>--}}
                    {{--                    @endif--}}

                    <input type="file" wire:model="logo"/>
                    <div wire:loading wire:target="logo">Uploading...</div>
                    <div>
                        @error('logo') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('remind-me-later')" wire:loading.attr="disabled">
                {{ __('Remind me later') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Finish') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
