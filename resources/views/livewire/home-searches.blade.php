<div>
    <div class="hidden md:inline-block items-center">
        @foreach($companies as $company)
            <x-remove-filter :element-id="$company->id" :element-name="$company->name" filter="companies"
                                     class="Company"/>
        @endforeach

        @foreach($industries as $industry)
            <x-remove-filter :element-id="$industry->id" :element-name="$industry->name" filter="industries"
                                     class="Industry"/>
        @endforeach

        @foreach($keywords as $keyword)
            <x-remove-filter :element-id="$keyword->id" :element-name="$keyword->name" filter="keywords"
                                     class="Keyword"/>
        @endforeach

        @foreach($locations as $location)
            <x-remove-filter :element-id="$location->id" :element-name="$location->name" filter="locations"
                                     class="City"/>
        @endforeach

        @foreach($coverages as $coverage)
            <x-remove-filter :element-id="$coverage->id" :element-name="$coverage->coverageable->name"
                                     filter="coverages" class="Coverageable"/>
        @endforeach

        @foreach($foundations as $foundation)
            <x-remove-filter :element-id="$foundation->id" :element-name="$foundation->description"
                                     filter="foundations" class="Foundation"/>
        @endforeach

        @foreach($sales as $sale)
            <x-remove-filter :element-id="$sale->id" :element-name="$sale->description" filter="sales"
                                     class="Sale"/>
        @endforeach

        @foreach($certifications as $certification)
            <x-remove-filter :element-id="$certification->id" :element-name="$certification->name"
                                     filter="certifications" class="Certification"/>
        @endforeach

        @foreach($payments as $payment)
            <x-remove-filter :element-id="$payment->id" :element-name="$payment->detail" filter="payments"
                                     class="Payment"/>
        @endforeach

        @foreach($employees as $employee)
            <x-remove-filter :element-id="$employee->id" :element-name="$employee->description"
                                     filter="employees"
                                     class="Employee"/>
        @endforeach

        @foreach($multinationals as $multinational)
            <x-remove-filter :element-id="$multinational" :element-name="$multinational ? 'Yes' : 'No'"
                                     filter="multinationals"/>
        @endforeach

        @foreach($company_types as $companyType)
            <x-remove-filter :element-id="$companyType" :element-name="$companyType ? 'Public' : 'Private'"
                                     filter="company_types"/>
        @endforeach

        @foreach($segments as $segment)
            <x-remove-filter :element-id="$segment->id" :element-name="$segment->name" filter="segments"
                                     class="Segment"/>
        @endforeach

        @foreach($activities as $activity)
            <x-remove-filter :element-id="$activity->id" :element-name="$activity->description"
                 filter="activities" class="Activity"/>
        @endforeach

        @foreach($date_ranges as $date_range)
            <x-remove-filter :element-id="$date_range" :element-name="$date_range" filter="date_ranges"/>
        @endforeach

        @foreach($request_types as $requestType)
            <x-remove-filter :element-id="$requestType" :element-name="$requestType" filter="request_types"/>
        @endforeach
    </div>
</div>
