<div>
    <x-select-filter placeholder="Años en mercado" id="selectedExperiences">
        @foreach($experiences as $experience)
            <option value="{{ $experience->id }}">{{ $experience->detail }}</option>
        @endforeach
    </x-select-filter>
</div>
