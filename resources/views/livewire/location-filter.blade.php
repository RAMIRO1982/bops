<div>
    <x-select-filter placeholder="Ubicaciones" id="selectedLocations">
        @foreach($cities as $city)
            <option value="{{ $city->id }}">{{ $city->name }}</option>
        @endforeach
    </x-select-filter>
</div>
