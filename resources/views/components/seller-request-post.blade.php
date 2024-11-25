<div {{ $attributes->merge(['class' => 'bg-white dark:bg-black p-4 rounded-md shadow-lg text-[#336699] space-y-2']) }}>
    <div class="flex justify-between items-start w-full">
        @if(!isset($user) || $user)
            <x-user-post-signature :user="$supplierRequest->user" :email="false" class="-ml-1" />
        @endif
        <x-supplier-request.state :$supplierRequest/>
    </div>

    <flux:heading class="text-left">
        {{ $supplierRequest->required_product }}
        @if($supplierRequest->coverages->count() > 0)
            {{ __('in').' '.implode(', ', $supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray()) }}
        @endif
    </flux:heading>

    @if($supplierRequest->activities->count() > 0)
        <div class="flex flex-wrap items-center justify-left space-x-1">
            <flux:subheading class="mb-1">{{ __('Seeking') }}</flux:subheading>
            @foreach($supplierRequest->activities as $activity)
                <flux:badge variant="pill" size="sm" color="lime" class="mb-1">{{ $activity->description }}</flux:badge>
            @endforeach
        </div>
    @endif

    @if($supplierRequest->segments->count() > 0)
        <div class="flex flex-wrap items-center justify-left space-x-1">
            <flux:subheading class="mb-1">{{ __('in the categories of') }}</flux:subheading>
            @foreach($supplierRequest->segments as $segment)
                <flux:badge variant="pill" size="sm" color="lime" class="mb-1">{{ $segment->name }}</flux:badge>
            @endforeach
        </div>
    @endif

    @if(!empty($supplierRequest->request_type))
        <div class="flex flex-wrap items-center justify-left space-x-1">
            <flux:subheading class="mb-1">{{ __('for') }}</flux:subheading>
            @if($supplierRequest->request_type == 'urgent_purchase')
                <flux:badge variant="pill" size="sm" color="red">
                    {{ __($supplierRequest->request_type->label()) }}
                </flux:badge>
            @else
                <flux:badge variant="pill" size="sm" color="lime">
                    {{ __($supplierRequest->request_type->label()) }}
                </flux:badge>
            @endif
        </div>
    @endif

    <div>
        <flux:subheading class="text-left">
            <span class="underline underline-offset-2">{{ __('Search details') }}</span>: {{ $supplierRequest->description }}
        </flux:subheading>
    </div>

    @if(isset($footer))
        <div class="flex items-center justify-between !mt-6">
            {{  $footer }}
        </div>
    @endif
</div>
