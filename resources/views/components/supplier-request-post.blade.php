<div {{ $attributes->merge(['class' => 'bg-white p-4 rounded-md shadow-lg text-[#336699]']) }}>
    <div class="flex justify-between items-start w-full">
        @if(!isset($user) || $user)
            <x-user-post-signature :user="$supplierRequest->user" :email="false" class="-ml-1" />
        @endif
        <x-supplier-request.state :$supplierRequest/>
    </div>
    <p class="text-left text-xs md:text-base font-semibold my-2">
        {{ $supplierRequest->required_product }}
        @if($supplierRequest->coverages->count() > 0)
            {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
        @endif
    </p>
    @if($supplierRequest->activities->count() > 0)
        <div class="flex flex-wrap items-center justify-left my-1">
            <div class="text-sm mb-1 mr-1">{{ __('Seeking') }}</div>
            @foreach($supplierRequest->activities as $activity)
                <x-primary-pill>{{ $activity->description }}</x-primary-pill>
            @endforeach
        </div>
    @endif

    @if($supplierRequest->segments->count() > 0)
        <div class="flex flex-wrap items-center justify-left my-1">
            <div class="text-sm mb-1 mr-1">{{ __('in the categories of') }}</div>
            @foreach($supplierRequest->segments as $segment)
                <x-primary-pill>{{ $segment->name }}</x-primary-pill>
            @endforeach
        </div>
    @endif

    @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
        <div class="flex flex-wrap items-center justify-left my-1">
            <div class="text-sm mb-1 mr-1">{{ __('for') }}</div>
            @if($supplierRequest->request_type == 'urgent_purchase')
                <x-danger-pill>{{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}</x-danger-pill>
            @else
                <x-primary-pill>{{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}</x-primary-pill>
            @endif
        </div>
    @endif

    <p class="text-left mt-2 text-xs md:text-sm">
        <span class="font-semibold mr-1">{{ __('Search details') }}:</span>{{ $supplierRequest->description }}
    </p>
    @if(isset($footer))
        <div class="flex items-center justify-between mt-5">
            {{  $footer }}
        </div>
    @endif
</div>
