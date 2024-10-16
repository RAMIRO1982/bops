<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <flux:heading class="!text-[#336699] mb-6">{{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</flux:heading>

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <flux:input wire:model="email" type="email" label="{{ __('Email') }}" :value="old('email')"/>

            <div class="flex items-center justify-end mt-4">
                <x-button type="submit" class="capitalize">{{ __('Email Password Reset Link') }}</x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
