<div>
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <x-supplier-request-short-post :$supplierRequest>
                <x-slot name="footer">
                    <button class="border border-gray-200 text-gray-500 p-2 rounded-md shadow-md cursor-pointer w-fit md:w-72 text-xs md:md:text-base text-left"
                            x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', {id: {{ $supplierRequest->id }}})">
                        {{ __('Enter recommendation...') }}</button>
                    <x-share-buttons :message="__('Hey! check out this sales opportunity on BOPS')"
                        :shortUrl="$supplierRequest->buyerCommunityShortUrl->default_short_url"/>
                </x-slot>
            </x-supplier-request-short-post>
        @empty
            <div class="bg-white p-4 rounded-md shadow text-center">
                <p class="text-[#336699] font-bold uppercase">{{ __('No results found.') }}</p>
            </div>
        @endforelse

        <livewire:buyer-community-suggestion/>
        <livewire:rate-company lazy />

        @if($supplierRequests->hasMorePages())
            <div x-data="" x-intersect="$wire.loadMore()"></div>
        @endif
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
