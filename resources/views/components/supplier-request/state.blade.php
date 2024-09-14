@props([
    /** @var \App\Models\SupplierRequest */
    'supplierRequest'
])

@if($supplierRequest->state == 'active')
    <x-success-pill {{ $attributes->class(['flex flex-row justify-between items-center w-fit py-1']) }}>
        <div class="relative flex items-center w-3.5 h-3.5 !mr-1.5">
            <span class="absolute inline-flex w-full h-full rounded-full opacity-75 bg-green-600 animate-ping"></span>
            <span class="relative inline-flex w-3.5 h-3.5 rounded-full bg-green-600"></span>
        </div>
        {{ Str::ucfirst(__($supplierRequest->state)) }}
    </x-success-pill>
@else
    <x-info-pill class="flex flex-row justify-between items-center w-fit">
        <x-icons.check class="!size-5 !mr-0.5"/>
        {{ Str::ucfirst(__($supplierRequest->state)) }}
    </x-info-pill>
@endif
