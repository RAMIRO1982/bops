<div {{ $attributes->merge(['class' => 'bg-white dark:bg-black p-4 rounded-md shadow-lg text-[#336699] space-y-2']) }}>
    <div class="flex justify-between items-start w-full">
        @if(!isset($user) || $user)
            <x-user-post-signature :user="$supplierRequest->user" :email="false" class="-ml-1" />
        @endif
        <x-supplier-request.state :$supplierRequest/>
    </div>

    <flux:heading class="text-left !text-[#336699]">
        {{ $supplierRequest->required_product }}
        @if($supplierRequest->coverages->count() > 0)
            {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
        @endif
    </flux:heading>

    @if($supplierRequest->activities->count() > 0)
        <div class="flex flex-wrap items-center justify-left">
            <flux:subheading class="mb-1 mr-1 !text-[#336699]">{{ __('Seeking') }}</flux:subheading>
            @foreach($supplierRequest->activities as $activity)
                <flux:badge variant="pill" size="sm" color="lime">{{ $activity->description }}</flux:badge>
            @endforeach
        </div>
    @endif

    @if($supplierRequest->segments->count() > 0)
        <div class="flex flex-wrap items-center justify-left">
            <flux:subheading class="mb-1 mr-1 !text-[#336699]">{{ __('in the categories of') }}</flux:subheading>
            @foreach($supplierRequest->segments as $segment)
                <flux:badge variant="pill" size="sm" color="lime">{{ $segment->name }}</flux:badge>
            @endforeach
        </div>
    @endif

    @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
        <div class="flex flex-wrap items-center justify-left">
            <flux:subheading class="mb-1 mr-1 !text-[#336699]">{{ __('for') }}</flux:subheading>
            @if($supplierRequest->request_type == 'urgent_purchase')
                <flux:badge variant="pill" size="sm" color="red">
                    {{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}
                </flux:badge>
            @else
                <flux:badge variant="pill" size="sm" color="lime">
                    {{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}
                </flux:badge>
            @endif
        </div>
    @endif

    <flux:subheading class="text-left !text-[#336699]">
        <span class="font-semibold mr-1">{{ __('Search details') }}:</span>{{ $supplierRequest->description }}
    </flux:subheading>

    @if(isset($footer))
        <div class="flex items-center justify-between !mt-6">
            {{  $footer }}
        </div>
    @endif
</div>
