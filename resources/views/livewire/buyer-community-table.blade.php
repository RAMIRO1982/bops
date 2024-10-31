<div>
    <div class="space-y-4 mb-5">
        @forelse($buyerPosts as $buyerPost)
            @if($buyerPost->postable_type == \App\Models\BuyerPublication::class)
                <x-buyer-publication :publication="$buyerPost->postable">
                    <x-slot name="footer">
                        <flux:button class="!text-zinc-400 !font-light w-80 justify-between h-10 cursor-text"
                                     x-on:click="$dispatch('show-publication-modal', {id: {{ $buyerPost->postable_id }}})"
                                     icon-trailing="paper-airplane">{{ __('Enter comment') }}..</flux:button>
                        @if($buyerPost->postable->responses->count())
                            <div class="flex items-center justify-center">
                                <flux:button icon-trailing="chat-bubble-left" variant="ghost" icon-variant="outline"
                                             x-on:click="$dispatch('show-publication-modal', {id: {{ $buyerPost->postable_id }}})"
                                             x-tooltip="{{ __('See comments') }}"
                                             class="!text-zinc-500" size="sm"
                                >{{ $buyerPost->postable->responses->count() }}</flux:button>
                            </div>
                        @endif
                    </x-slot>
                </x-buyer-publication>
            @elseif($buyerPost->postable_type == \App\Models\SupplierRequest::class)
                <x-supplier-request-short-post :supplierRequest="$buyerPost->postable">
                    @if($buyerPost->postable->state != 'finished')
                        <x-slot name="footer">
                            <flux:button variant="ghost" icon="hand-thumb-up" size="sm"
                                         class="!bg-[#f8d525] hover:!bg-yellow-500"
                                         x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', {id: {{ $buyerPost->postable_id }}})"
                            >{{ __('Enter recommendation') }}</flux:button>
                            <x-share-buttons :message="__('Check out this supplier request in BOPS')"
                                :shortUrl="$buyerPost->postable->buyerCommunityShortUrl->default_short_url"/>
                        </x-slot>
                    @endif
                </x-supplier-request-short-post>
            @endif
        @empty
            <div class="bg-white p-4 rounded-md shadow text-center">
                <p class="text-[#336699] font-bold uppercase">{{ __('No results found.') }}</p>
            </div>
        @endforelse

        <livewire:buyer-community-suggestion/>
        <livewire:rate-company lazy />

        @if($buyerPosts->hasMorePages())
            <div x-data x-intersect="$wire.loadMore()"></div>
        @endif
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
