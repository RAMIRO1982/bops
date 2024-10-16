<div {{ $attributes->merge(['class' => 'divide-y divide-gray-200 space-y-3']) }}>
    @if($company->segments->count() > 0)
        <div>
            <flux:heading class="flex flex-row space-x-1">
                <div>{{ __('Industry') }}:</div>
                <flux:subheading>
                    {{ $company->segments()->first()->industry->name }}
                </flux:subheading>
            </flux:heading>
        </div>

        <x-company.attribute.list attributeName="Segments"
                                  :elements="$company->segments->map(fn($segment) => ['name' => $segment->name])"/>
    @endif

    @if($company->activities->count() > 0)
        <x-company.attribute.list attributeName="Activities"
                                  :elements="$company->activities->map(fn($activity) => ['name' => $activity->description])"/>
    @endif

    @if($company->locations->count() > 0)
        <x-company.attribute.list attributeName="Locations"
                                  :elements="$company->locations->map(fn($location) => ['name' => $location->name])"/>
    @endif

    @if($company->coverages->count() > 0)
        <x-company.attribute.list attributeName="Coverage"
                                  :elements="$company->coverages->map(fn($coverage) => ['name' => $coverage->getCustomName()])"/>
    @endif

    @if($company->products->count() > 0)
        <x-company.attribute.list attributeName="Products and Services"
                                  :elements="$company->products->map(fn($product) => ['name' => $product->description])"/>
    @endif

    @if($company->clients->count() > 0)
        <x-company.attribute.list attributeName="Clients"
                                  :elements="$company->clients->map(fn($client) => ['name' => $client->name])"/>
    @endif

    @if($company->certifications->count() > 0)
        <x-company.attribute.list attributeName="Certifications"
                                  :elements="$company->certifications->map(fn($certification) => ['name' => $certification->name])"/>
    @endif

    @if((!auth()->check() || auth()->user()->isBuyer()) && $company->sellerPaymentTerms()->count() > 0)
        <x-company.attribute.list attributeName="Payment term accepted"
                                  :elements="$company->sellerPaymentTerms->map(fn($payment) => ['name' => $payment->detail])"/>
    @endif

    @if(auth()->check() && auth()->user()->isSeller() && $company->buyerPaymentTerms()->count() > 0)
        <x-company.attribute.list attributeName="Payment term to suppliers"
                                  :elements="$company->buyerPaymentTerms->map(fn($payment) => ['name' => $payment->detail])"/>
    @endif

    @if(!empty($company->differential))
        <div class="flex flex-col justify-center pt-3">
            <flux:heading>{{ __('Differential between the company and its competitors') }}:</flux:heading>
            <flux:subheading>{{ $company->differential }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->type_clients))
        <div class="flex flex-row pt-3 space-x-1">
            <flux:heading>{{ __('Type of Clients') }}:</flux:heading>
            <flux:subheading>{{ $company->type_clients }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->foundation_year))
        <div class="flex flex-row pt-3 space-x-1">
            <flux:heading>{{ __('Foundation') }}:</flux:heading>
            <flux:subheading>{{ $company->foundation_year }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->tax_id))
        <div class="flex flex-row pt-3 space-x-1">
            <flux:heading>{{ __('Tax ID') }}:</flux:heading>
            <flux:subheading>{{ $company->tax_id }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->address))
        <div class="flex flex-col justify-center pt-3">
            <flux:heading>{{ __('Company main address') }}:</flux:heading>
            <flux:subheading>{{ $company->address }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->sales))
        <div class="flex flex-row pt-3 space-x-1">
            <flux:heading>{{ __('Last year sales (USD)') }}:</flux:heading>
            <flux:subheading>{{ $company->sales }}</flux:subheading>
        </div>
    @endif

    @if(!empty($company->employees))
        <div class="flex flex-row pt-3 space-x-1">
            <flux:heading>{{ __('Employees') }}:</flux:heading>
            <flux:subheading>{{ $company->employees }}</flux:subheading>
        </div>
    @endif

    <div class="flex flex-row pt-3 space-x-1">
        <flux:heading>{{ __('Company Type') }}:</flux:heading>
        <flux:subheading>{{ $company->public ? __('Public') : __('Private') }}</flux:subheading>
    </div>
</div>
