<x-guest-layout>
    <div class="flex items-center justify-center mx-auto my-auto max-w-xl py-16">
        <flux:card class="space-y-4 shadow-lg">
            <flux:heading size="xl" class="text-center">{{ __('We\'ve Heard You') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('We\'re sorry to see you go! Your preference is important to us, and we respect your decision not to receive further notifications. If you change your mind in the future, you can always resubscribe from your settings page. Thank you for your time, and we hope to offer you content that interests you in the future. Have a great day!') }}
            </flux:subheading>
            <flux:subheading size="lg">{{ __('Thank you for using BOPS!') }}</flux:subheading>
        </flux:card>
    </div>
</x-guest-layout>
