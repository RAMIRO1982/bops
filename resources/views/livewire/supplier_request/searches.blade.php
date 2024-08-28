<div>
    <div class="hidden md:inline-block items-center mt-1">
        @foreach($request_numbers as $id)
            <x-remove-filter :element-id="$id" :element-name="$id" filter="request_numbers"/>
        @endforeach

        @foreach($date_ranges as $date_range)
            <x-remove-filter :element-id="$date_range" :element-name="$date_range" filter="date_ranges"/>
        @endforeach

        @foreach($this->coverages as $coverage)
            <x-remove-filter :element-id="$coverage->id" :element-name="$coverage->coverageable->name"
                                     filter="coverages" class="Coverage"/>
        @endforeach

        @foreach($segments as $segment)
            <x-remove-filter :element-id="$segment->id" :element-name="$segment->name" filter="segments"
                                     class="Segment"/>
        @endforeach

        @foreach($required_products as $requiredProduct)
            <x-remove-filter :element-id="$requiredProduct" :element-name="$requiredProduct" filter="required_products"/>
        @endforeach
    </div>
</div>
