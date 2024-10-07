<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo/>
        </x-slot>

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5 -mt-5">
            @csrf

            <flux:input wire:model="email" type="email" label="{{ __('Email') }}" :value="old('email')"/>

            <flux:input wire:model="password" type="password" label="{{ __('Password') }}" viewable/>

            <flux:checkbox wire:model="remember" label="{{ __('Remember me') }}"/>

            <div class="flex flex-row justify-between items-center">
                <flux:button href="{{ route('register') }}">{{ __('Register') }}</flux:button>

                <div class="flex items-center justify-end space-x-2">
                    @if (Route::has('password.request'))
                        <flux:button variant="ghost" href="{{ route('password.request') }}"
                                     class="!text-[#336699]">{{ __('Forgot your password?') }}</flux:button>
                    @endif

                    <flux:button variant="ghost" type="submit"
                                 class="!bg-[#336699] !text-white hover:!bg-cyan-600 active:!bg-cyan-600">{{ __('Log in') }}</flux:button>
                </div>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
