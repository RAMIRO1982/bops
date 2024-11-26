<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center bg-dots-darker bg-center selection:text-white">
        <div class="max-w-screen-xl mx-auto w-full">
            <div class="flex justify-end items-center py-3 px-5">
                <flux:button :href="route('supplier-requests.index')" icon="arrow-uturn-left" variant="filled"
                          x-on:click="loading = true">
                    {{ __('Back to your requests') }}
                </flux:button>
            </div>

            <flux:separator/>

            <div class="flex flex-col md:flex-row justify-center md:justify-between items-center md:items-start space-y-6 md:space-y-0 md:space-x-6 mt-5 md:divide-x md:h-[55vh]">
                <div class="w-full md:w-1/2 space-y-1 px-5 md:px-0">
                    <flux:subheading size="xl">
                        {{ __('Request Details') }}
                    </flux:subheading>
                    <x-seller-request-post :$supplierRequest />
                </div>

                <flux:separator class="md:hidden"/>

                <div class="w-full md:w-1/2 space-y-3 px-5 md:px-0 md:pl-6">
                    <flux:subheading size="xl">{{ __('Supplier information') }}</flux:subheading>
                    <livewire:supplier-request-suggestions :$supplierRequest/>
                </div>
            </div>

            <div class="flex justify-center items-center py-3 px-5">
                <livewire:SupplierRequestSOS :$supplierRequest/>
            </div>
        </div>
    </div>
</x-app-layout>
