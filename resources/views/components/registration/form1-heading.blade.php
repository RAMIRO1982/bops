<flux:heading size="lg" class="!text-[#336699] capitalize">
    @if(auth()->user()->isBuyer())
        {{ __('Buyer Information') }}
    @else
        {{ __('Seller Information') }}
    @endif
</flux:heading>
