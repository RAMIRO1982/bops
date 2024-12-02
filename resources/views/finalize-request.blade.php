<x-guest-layout>
    <div class="flex items-center justify-center mx-auto my-auto max-w-xl py-16">
        <flux:card class="space-y-4">
            <flux:heading size="xl" class="text-center">{{ __('Completion confirmation') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('You have chosen to end the request for this supplier search. From now on, you will not receive any further notifications or emails related to this specific request.') }}
            </flux:subheading>
            <flux:subheading size="lg">
                {{ __('If this action was an error or you wish to return to your requests, you can manage your supplier searches in') }}:
            </flux:subheading>
            <div class="text-center">
                <x-button :href="route('supplier-requests.index')">Mis Solicitudes</x-button>
            </div>

            <flux:subheading size="lg">{{ __('Thank you for using BOPS!') }}</flux:subheading>
        </flux:card>
    </div>
</x-guest-layout>
