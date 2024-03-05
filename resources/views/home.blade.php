<x-app-layout>
    {{--    @if(auth()->check())--}}
    {{--        <livewire:company-registration-continue/>--}}
    {{--    @endif--}}
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-scroll md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <livewire:dashboard-searches/>
            <livewire:company-filters/>
            <div class="mt-4">
                <div class="flex">
                    <livewire:company-table/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
