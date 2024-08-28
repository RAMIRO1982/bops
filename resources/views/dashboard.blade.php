<x-app-layout>
    @if(request()->route()->getName() == 'dashboard' && auth()->user()->isBuyer())
        <div class="flex justify-center items-center mt-0.5 mb-2">
            <livewire:home-searcher/>
        </div>
    @endif

    <livewire:company-registration-reminder :$segments :$coverages/>

    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            @if(auth()->user()->isSeller())
                <div class="hidden md:block text-2xl font-bold my-0 text-[#336699] mt-1">{{ __('Look for active sales opportunities by:') }}</div>
            @endif
            <livewire:home-searches/>
            @if(auth()->user()->isBuyer())
                <livewire:buyer-home-filters :$coverages :$segments lazy />
                <livewire:buyer-home-table :coveragesCollection="$coverages" />
            @elseif(auth()->user()->isSeller())
                <livewire:supplier-home-filters :$coverages :$segments lazy />
                <livewire:supplier-home-table/>
            @endif
        </div>
    </div>
    <livewire:create-supplier-request :$coverages :$segments />
</x-app-layout>
