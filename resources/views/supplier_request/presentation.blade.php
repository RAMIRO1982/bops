<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:justify-between mt-0 space-y-6 md:space-y-0 md:mt-16 md:space-x-10">
                <flux:card class="w-full md:w-1/2 space-y-6 shadow-lg">
                    <div class="flex">
                        <div class="flex-1 text-center">
                            <flux:heading size="xl" class="!text-[#336699]">{{ __('Connect with the suppliers you need') }}</flux:heading>

                            <flux:subheading size="lg">
                                {{ __('Publish your') }} <span class="font-bold">{{ __('supplier search request') }}</span> {{ __('and receive recommendations from the community or proposals from companies that meet your requirements') }}
                            </flux:subheading>
                        </div>
                    </div>

                    <div class="flex justify-center">
                        <x-button type="button" icon="user-plus" iconVariant="outline"
                                  x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                            {{ __('Request a supplier') }}
                        </x-button>
                    </div>
                </flux:card>

                <flux:card class="w-full md:w-1/2 space-y-6 shadow-lg">
                    <div class="flex">
                        <div class="flex-1 text-center">
                            <flux:heading size="xl" class="!text-[#336699]">{{ __('Recommend trusted companies') }}</flux:heading>

                            <flux:subheading size="lg">
                                {{ __('Help community buyers connect with suppliers you know or have worked with') }}
                            </flux:subheading>
                        </div>
                    </div>

                    <div class="flex justify-center !mt-12">
                        <x-button type="button" icon="hand-thumb-up" iconVariant="outline"
                                  :href="route('buyer-communities.index')" x-on:click="loading = true">
                            {{ __('Recommend a supplier') }}
                        </x-button>
                    </div>
                </flux:card>
            </div>
        </div>
        <livewire:create-supplier-request :$coverages :$segments />
    </div>
</x-app-layout>
