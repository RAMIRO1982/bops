<div>
    <x-select-filter placeholder="Segmento" id="selectedSegments">
        @foreach($services as $service)
            <optgroup label="{{ $service->name }}">
                @foreach($service->segments as $segment)
                    <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </x-select-filter>
</div>
