<x-form-section submit="updatePassword">
    <x-slot name="title">
        {{ __('Update Password') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Ensure your account is using a long, random password to stay secure.') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <flux:input :label="__('Current Password')" :badge="__('Required')" wire:model="state.current_password"
                        type="password" />
            <x-input-error for="current_password" class="mt-2" />
        </div>

        <div class="col-span-3">
            <flux:input :label="__('New Password')" :badge="__('Required')" wire:model="state.password"
                        type="password" />
            <x-input-error for="password" class="mt-2" />
        </div>

        <div class="col-span-3">
            <flux:input :label="__('Confirm Password')" :badge="__('Required')" wire:model="state.password_confirmation"
                        type="password" />
            <x-input-error for="password_confirmation" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <x-button type="submit">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
