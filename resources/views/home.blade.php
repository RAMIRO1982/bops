<x-app-layout>
    @if(auth()->check())
        @livewire('company-registration-reminder')
    @endif
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto px-6 md:px-8 pt-0 md:pt-4">
            @if(auth()->check() && auth()->user()->isSupplier())
                <div class="hidden md:block text-2xl font-bold my-0">{{ __('Look for active sales opportunities by:') }}</div>
            @endif
            <livewire:home-searches/>
            @if(!auth()->check() || auth()->user()->isBuyer())
                <livewire:buyer-home-filters lazy />
                <livewire:buyer-home-table/>
            @elseif(auth()->user()->isSupplier())
                <livewire:supplier-home-filters lazy />
                <livewire:supplier-home-table/>
            @endif
        </div>
    </div>
</x-app-layout>
