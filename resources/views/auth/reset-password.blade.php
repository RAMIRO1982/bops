<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <flux:input wire:model="email" type="email" label="{{ __('Email') }}" :badge="__('Required')"
                        :value="old('email', $request->email)"/>

            <flux:input wire:model="password" type="password" label="{{ __('Password') }}" :badge="__('Required')"/>

            <flux:input wire:model="password_confirmation" type="password" label="{{ __('Confirm Password') }}" :badge="__('Required')"/>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Reset Password') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
