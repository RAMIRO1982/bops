<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center border-b p-5 shadow-md">
                <div class="text-2xl font-bold text-[#336699]">{{ __('My Requests') }}</div>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <button class="flex flex-col items-center group rounded-full bg-blue-50 px-4 py-1 hover:bg-blue-100 w-[115px]"
                            x-tooltip="{{ __('Request a supplier') }}"
                            x-on:click="loading = true; $dispatch('show-supplier-request-modal')"
                    >
                        <x-icons.user.plus/>
                        <div class="text-sm text-[#336699] font-medium">{{ __('Request') }}</div>
                    </button>
                    <button class="hidden md:flex flex-col items-center group rounded-full bg-blue-50 px-4 py-1 hover:bg-blue-100 w-[115px]"
                            x-tooltip="{{ __('Recommend a supplier') }}"
                            x-on:click="loading = true; document.location.href='{{ route('buyer-communities.index') }}'"
                    >
                        <x-icons.thumb.up class="stroke-[#336699]"/>
                        <div class="text-sm text-[#336699] font-medium">{{ __('Recommend') }}</div>
                    </button>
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
