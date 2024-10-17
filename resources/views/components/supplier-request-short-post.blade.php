<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-900 p-4 rounded-md shadow-lg text-[#336699]']) }}>
    <div class="flex justify-between items-start w-full space-x-2">
        @if(!isset($user) || $user)
            <x-user-post-signature :user="$supplierRequest->user" :email="false" class="-ml-1" />
        @endif
        <x-supplier-request.state :$supplierRequest/>
    </div>
    <p class="text-left text-xs md:text-sm my-2">
        {{ $supplierRequest->required_product }}
        @if($supplierRequest->coverages->count() > 0)
            {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
        @endif
    </p>
    @if(isset($footer))
        <div class="flex items-center justify-between mt-5">
            {{  $footer }}
        </div>
    @endif
</div>
