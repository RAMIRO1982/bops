<x-app-layout>
    @if(request()->route()->getName() == 'dashboard' && auth()->user()->isBuyer())
        <div class="flex justify-center items-center my-2">
            @livewire('SearcherConfirmedCompany')
        </div>
    @endif

    <livewire:company-registration-reminder :$segments :$coverages/>

    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            @if(auth()->user()->isSeller())
                <flux:heading size="xl" class="hidden md:block !text-[#336699] mt-1">{{ __('Look for active sales opportunities by:') }}</flux:heading>
            @endif
            <livewire:home-searches/>
            @if(auth()->user()->isBuyer())
                <livewire:buyer-home-filters :$coverages :$segments lazy />
                <livewire:buyer-home-table :coveragesCollection="$coverages" />
                <livewire:create-supplier-request :$coverages :$segments />
            @elseif(auth()->user()->isSeller())
                <livewire:seller-home-filters :$coverages :$segments lazy />
                <livewire:seller-home-table/>
            @endif
        </div>
    </div>
</x-app-layout>
