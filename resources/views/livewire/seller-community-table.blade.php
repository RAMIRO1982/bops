<div>
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <x-seller-request-post :$supplierRequest>
                @if($supplierRequest->state != 'finished')
                    <x-slot name="footer">
                        @if($supplierRequest->state == 'active')
                            @can('apply', $supplierRequest)
                                <flux:button type="button" variant="ghost" size="sm"
                                          class="!bg-[#f8d525] hover:!bg-yellow-500"
                                          x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', { id: {{ $supplierRequest->id }} })"
                                            icon="paper-airplane"
                                >
                                    {{ __('Apply as a supplier') }}</flux:button>
                            @else
                                <flux:badge variant="pill" icon="check-circle">{{ __('Applied') }}</flux:badge>
                            @endcan
                        @endif

                        <x-share-buttons :message="__('Check out this supplier request in BOPS')"
                            :shortUrl="$supplierRequest->sellerCommunityShortUrl->default_short_url"/>
                    </x-slot>
                @endif
            </x-seller-request-post>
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
