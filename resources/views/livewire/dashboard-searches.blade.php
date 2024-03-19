<div>
    <div class="flex flex-row items-center mb-1">
        @foreach($companies as $company)
            <x-remove-company-filter :element-id="$company->id" :element-name="$company->name" filter="companies"
                                     class="Company"/>
        @endforeach

        @foreach($industries as $industry)
            <x-remove-company-filter :element-id="$industry->id" :element-name="$industry->name" filter="industries"
                                     class="Industry"/>
        @endforeach

        @foreach($keywords as $keyword)
            <x-remove-company-filter :element-id="$keyword->id" :element-name="$keyword->name" filter="keywords"
                                     class="Keyword"/>
        @endforeach

        @foreach($locations as $location)
            <x-remove-company-filter :element-id="$location->id" :element-name="$location->name" filter="locations"
                                     class="City"/>
        @endforeach

        @foreach($coverages as $coverage)
            <x-remove-company-filter :element-id="$coverage->id" :element-name="$coverage->coverageable->name"
                                     filter="coverages" class="Coverageable"/>
        @endforeach

        @foreach($foundations as $foundation)
            <x-remove-company-filter :element-id="$foundation->id" :element-name="$foundation->description"
                                     filter="foundations" class="Foundation"/>
        @endforeach

        @foreach($sales as $sale)
            <x-remove-company-filter :element-id="$sale->id" :element-name="$sale->description" filter="sales"
                                     class="Sale"/>
        @endforeach

        @foreach($certifications as $certification)
            <x-remove-company-filter :element-id="$certification->id" :element-name="$certification->name"
                                     filter="certifications" class="Certification"/>
        @endforeach

        @foreach($payments as $payment)
            <x-remove-company-filter :element-id="$payment->id" :element-name="$payment->detail" filter="payments"
                                     class="Payment"/>
        @endforeach

        @foreach($employees as $employee)
            <x-remove-company-filter :element-id="$employee->id" :element-name="$employee->description"
                                     filter="employees"
                                     class="Employee"/>
        @endforeach

        @foreach($multinationals as $multinational)
            <x-remove-company-filter :element-id="$multinational" :element-name="$multinational ? 'Yes' : 'No'"
                                     filter="multinationals"/>
        @endforeach

        @foreach($company_types as $companyType)
            <x-remove-company-filter :element-id="$companyType" :element-name="$companyType ? 'Public' : 'Private'"
                                     filter="company_types"/>
        @endforeach

        @foreach($segments as $segment)
            <x-remove-company-filter :element-id="$segment->id" :element-name="$segment->name" filter="segments"
                                     class="Segment"/>
        @endforeach

        @foreach($activities as $activity)
            <x-remove-company-filter :element-id="$activity->id" :element-name="$activity->description"
                                     filter="activities"
                                     class="Activity"/>
        @endforeach
    </div>
</div>
