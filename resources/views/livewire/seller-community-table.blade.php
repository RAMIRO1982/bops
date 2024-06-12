<div>
    <div class="space-y-4">
        @forelse($supplierRequests as $supplierRequest)
            <x-supplier-request-post :supplierRequest="$supplierRequest">
                <x-slot name="footer">
                    <livewire:seller-community-suggestion :supplierRequest="$supplierRequest"
                        :key="$supplierRequest->id"/>
                    <x-share-buttons :message="__('Hey! check out this sales opportunity on BOPS')"
                        :link="route('seller-opportunities.index').'?request_numbers[0]='.$supplierRequest->id"/>
                </x-slot>
            </x-supplier-request-post>
        @empty
            <div class="bg-white p-4 rounded-md shadow text-center">
                <p class="text-blue-900 font-bold uppercase">{{ __('No results found.') }}</p>
            </div>
        @endforelse
        @if($supplierRequests->hasMorePages())
            <div x-data="" x-intersect="$wire.loadMore()"></div>
        @endif
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
