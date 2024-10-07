<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center border-b px-5 py-3 shadow-md">
                <flux:heading size="xl" class="!text-[#336699]">{{ __('My Requests') }}</flux:heading>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <flux:button variant="ghost" icon="user-plus" iconVariant="outline"
                                 x-tooltip="{{ __('Request a supplier') }}"
                                 class="!bg-blue-50 hover:!bg-blue-100 !text-[#336699]"
                                 x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                        {{ __('Request') }}
                    </flux:button>
                    <flux:button href="{{ route('buyer-communities.index') }}" variant="ghost" icon="hand-thumb-up"
                                 iconVariant="outline" x-tooltip="{{ __('Recommend a supplier') }}"
                                 class="!bg-blue-50 hover:!bg-blue-100 !text-[#336699]"
                                 x-on:click="loading = true">
                        {{ __('Recommend') }}
                    </flux:button>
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
