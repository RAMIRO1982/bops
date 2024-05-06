<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4 w-full">
            <h1 class="text-lg text-center font-bold p-2 text-gray-700 uppercase bg-gray-300 ml-2 rounded-lg">{{ __('Buyer community') }}</h1>
            <div class="container mx-auto mt-4 px-4 flex w-full">
                <!-- Filter Section -->
                <div class="w-0 md:w-1/4">
                    <livewire:community-filters lazy/>
                    <livewire:community-searches/>
                </div>

                <!-- Post List -->
                <div class="w-full md:w-3/4 ml-0 md:ml-4">
                    <livewire:buyer-community-table/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
