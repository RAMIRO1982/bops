<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center px-5 pt-5 pb-3 mb-3 border-b">
                <flux:heading size="xl" class="!text-[#336699]">{{ __('My Requests') }}</flux:heading>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <x-button type="button" icon="user-plus" iconVariant="outline"
                                 x-tooltip="{{ __('Request a supplier') }}"
                                 x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                        {{ __('Request') }}
                    </x-button>
                    <x-button type="button" href="{{ route('buyer-communities.index') }}" icon="hand-thumb-up"
                                 iconVariant="outline" x-tooltip="{{ __('Recommend a supplier') }}"
                                 x-on:click="loading = true" class="hidden md:block">
                        {{ __('Recommend') }}
                    </x-button>
                </div>
            </div>
            <livewire:supplier-request-searches/>
            <livewire:supplier-request-filters :$coverages :$segments lazy />
            <div class="mt-4">
                <div class="flex">
                    <livewire:supplier-request-table :arrayCoverages="$coverages" :arraySegments="$segments" />
                </div>
            </div>
        </div>
        <livewire:create-supplier-request :$coverages :$segments />
    </div>
</x-app-layout>
