<div class="mt-3 pt-3">
        @foreach($date_ranges as $date_range)
            <div>
                <x-remove-filter :element-id="$date_range" :element-name="$date_range" filter="date_ranges"/>
            </div>

        @endforeach

        @foreach($this->coverages as $coverage)
            <x-remove-filter :element-id="$coverage->id" :element-name="$coverage->coverageable->name"
                                     filter="coverages" class="Coverage"/>
        @endforeach

        @foreach($segments as $segment)
            <x-remove-filter :element-id="$segment->id" :element-name="$segment->name" filter="segments"
                                     class="Segment" />
        @endforeach

        @foreach($companies as $company)
            <x-remove-filter :element-id="$company->id" :element-name="$company->name" filter="companies"
                             class="Company" />
        @endforeach
</div>
