<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-screen-xl mx-auto w-full">
            <div class="flex justify-end items-center py-3 px-5">
                <flux:button :href="route('buyer-communities.index')" icon="arrow-uturn-left" variant="filled"
                          x-on:click="loading = true">
                    {{ __('Return to Supplier Requests') }}
                </flux:button>
            </div>

            <flux:separator/>

            <div class="flex justify-between items-start space-x-6 mt-5 divide-x">
                <div class="w-1/2 space-y-3">
                    <flux:subheading size="xl">
                        {{ __('Supplier request') }}
                    </flux:subheading>
                    <x-seller-request-post :$supplierRequest />
                </div>
                <div class="w-1/2 space-y-6 pl-6">
                    @if($supplierRequest->isFinished())
                        <flux:card class="!bg-gray-100">
                            <flux:heading size="lg">{{ __('This request is already finished') }}</flux:heading>
                            <flux:subheading>{{ __('You can not suggest a supplier for this request anymore') }}</flux:subheading>
                        </flux:card>
                    @else
                        <flux:subheading size="xl">{{ __('Supplier Suggestion') }}</flux:subheading>
                        <livewire:buyer-suggestion :$supplierRequest/>
                        <livewire:rate-company lazy />
                    @endif
                </div>
        </div>
    </div>
</x-app-layout>
