<div {{ $attributes->merge(['class' => 'p-4 rounded-md shadow-lg']) }}>
    <div class="flex justify-between items-start w-full space-x-2">
        @if(!isset($user) || $user)
            <x-user-post-signature :user="$supplierRequest->user" :email="false" class="-ml-1" />
        @endif
        <x-supplier-request.state :$supplierRequest/>
    </div>

    <div class="flex flex-row items-center space-x-2 mt-3">
        <flux:badge size="sm" variant="pill" class="hidden md:block">{{ __('Supplier request') }}</flux:badge>
        <flux:heading class="!font-light">
            {{ $supplierRequest->required_product }}
            @if($supplierRequest->coverages->count() > 0)
                {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
            @endif
        </flux:heading>
    </div>
    @if(isset($footer))
        <div class="flex items-center justify-between mt-5">
            {{  $footer }}
        </div>
    @endif
</div>
