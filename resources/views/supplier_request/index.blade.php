<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-4">
            <h1 class="text-lg text-center font-bold p-2 text-gray-700 uppercase bg-gray-300 rounded-lg">{{ __('Supplier Requests') }}</h1>
            <livewire:supplier-request-searches/>
            <livewire:supplier-request-filters lazy />
            <div class="mt-4">
                <div class="flex">
                    <livewire:supplier-request-table/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
