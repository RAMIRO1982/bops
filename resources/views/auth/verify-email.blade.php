<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <flux:heading class="!text-[#336699]">{{ __('Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</flux:heading>

        @if (session('status') == 'verification-link-sent')
            <flux:subheading class="!text-green-600">
                {{ __('A new verification link has been sent to the email address you provided in your profile settings.') }}
            </flux:subheading>
        @endif

        <div class="mt-4 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <x-button type="submit">
                        {{ __('Resend Verification Email') }}
                    </x-button>
                </div>
            </form>

            <div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf

                    <flux:button type="submit" variant="ghost" class="!text-[#336699] capitalize underline">
                        {{ __('Log Out') }}
                    </flux:button>
                </form>
            </div>
        </div>
    </x-authentication-card>
</x-guest-layout>
