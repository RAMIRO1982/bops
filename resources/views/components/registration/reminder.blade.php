<flux:heading size="xl" class="!text-[#336699]">
    @if(auth()->user()->isBuyer())
        {{ __('Make your searches more efficient!') }}
    @else
        {{ __('Increase your sales opportunities!') }}
    @endif
</flux:heading>
<flux:subheading size="sm" class="!text-[#336699]">
    @if(auth()->user()->isBuyer())
        {{ __('A little more information will allow us to provide more relevant data and connections.') }}
    @else
        {{ __('A little more information will allow you to stand out and be contacted easily.') }}
    @endif
    {{ __('It will only take you a few minutes.') }}
</flux:subheading>
