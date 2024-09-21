<div>
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <x-supplier-request-post :$supplierRequest
                                     @class(['!bg-gray-200 !shadow-none' => $supplierRequest->state == 'finished'])
            >
                @if($supplierRequest->state != 'finished')
                    <x-slot name="footer">
                        <x-button class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 w-fit mr-10 md:mr-0"
                                x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', { id: {{ $supplierRequest->id }} })">
                            {{ __('Apply as a supplier') }}</x-button>
                        <x-share-buttons :message="__('Check out this supplier request in BOPS')"
                            :shortUrl="$supplierRequest->sellerCommunityShortUrl->default_short_url"/>
                    </x-slot>
                @endif
            </x-supplier-request-post>
        @empty
            <div class="bg-white p-4 rounded-md shadow text-center">
                <p class="text-[#336699] font-bold uppercase">{{ __('No results found.') }}</p>
            </div>
        @endforelse

        <livewire:seller-community-suggestion />

        @if($supplierRequests->hasMorePages())
            <div x-data x-intersect="$wire.loadMore()"></div>
        @endif
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
