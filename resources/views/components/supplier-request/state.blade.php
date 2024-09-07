@props([
    /** @var \App\Models\SupplierRequest */
    'supplierRequest'
])

@if($supplierRequest->state == 'active')
    <x-success-pill {{ $attributes->class(['flex flex-row justify-between items-center space-x-1 w-20']) }}>
        <x-icons.volt class="!size-5"/>
        {{ Str::ucfirst(__($supplierRequest->state)) }}
    </x-success-pill>
@else
    <x-info-pill class="flex flex-row justify-between items-center space-x-1 w-24">
        <x-icons.check class="!size-5"/>
        {{ Str::ucfirst(__($supplierRequest->state)) }}
    </x-info-pill>
@endif
