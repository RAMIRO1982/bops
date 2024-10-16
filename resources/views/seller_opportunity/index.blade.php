<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto p-4 w-full">
            <flux:heading size="lg" class="text-center p-2 !text-white uppercase bg-[#336699] rounded-lg">{{ __('Latest requests') }}</flux:heading>
            <div class="container mx-auto mt-4 px-0 md:px-4 flex w-full">
                <!-- Filter Section -->
                <div class="w-0 md:w-1/4">
                    <livewire:community-filters :$coverages :$segments lazy />
                    <livewire:community-searches/>
                </div>

                <!-- Post List -->
                <div class="w-full md:w-3/4 ml-0 md:ml-4">
                    <livewire:seller-community-table/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
