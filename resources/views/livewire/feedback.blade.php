<div>
    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg" class="!text-[#336699]">{{ __('How can we help?') }}</flux:heading>

            <flux:separator />
        </div>

        <div class="w-full">
            <flux:select wire:model="subject" :label="__('I want to talk to BOPS to notify that:')"
                         :badge="__('Required')">
                <flux:option value="">{{ __('- Please choose an option -') }}</flux:option>
                @foreach(\App\Models\Feedback::SUBJECTS as $value => $subject)
                    <flux:option value="{{$value}}">{{ __($subject) }}</flux:option>
                @endforeach
            </flux:select>
        </div>

        <div class="w-full">
            <flux:input wire:model="email" type="email" label="{{ __('Contact mail') }}" :badge="__('Required')"/>
        </div>

        <div class="flex">
            <div class="w-full">
                <flux:textarea wire:model="description" label="{{ __('Description') }}" :badge="__('Required')"/>
            </div>
        </div>

        <div class="flex flex-row justify-end space-x-4">
            <x-secondary-button type="button" x-on:click="$wire.showModal = false">
                {{ __('Close') }}
            </x-secondary-button>

            <x-button type="submit" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send to BOPS') }}
            </x-button>
        </div>
    </flux:modal>
</div>
