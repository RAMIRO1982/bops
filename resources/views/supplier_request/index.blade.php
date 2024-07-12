<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto p-4">
            <livewire:supplier-request-searches/>
            <livewire:supplier-request-filters :$coverages :$segments lazy />
            <div class="mt-4">
                <div class="flex">
                    <livewire:supplier-request-table/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
