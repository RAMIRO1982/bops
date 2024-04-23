<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <h1 class="text-3xl text-center mb-5 font-bold border-b-2 border-gray-700 text-gray-700 pb-4">{{ __('Supplier Requests') }}</h1>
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
