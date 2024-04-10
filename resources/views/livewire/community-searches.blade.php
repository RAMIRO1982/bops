<div class="mt-3 pt-3">
        @foreach($date_ranges as $date_range)
            <div>
                <x-remove-filter :element-id="$date_range" :element-name="$date_range" filter="date_ranges" font-size="text-xs"/>
            </div>

        @endforeach

        @foreach($coverages as $coverage)
            <x-remove-filter :element-id="$coverage->id" :element-name="$coverage->coverageable->name" font-size="text-xs"
                                     filter="coverages" class="Coverage"/>
        @endforeach

        @foreach($segments as $segment)
            <x-remove-filter :element-id="$segment->id" :element-name="$segment->name" filter="segments"
                                     class="Segment"  font-size="text-xs"/>
        @endforeach
</div>
