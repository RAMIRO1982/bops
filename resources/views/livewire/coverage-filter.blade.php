<div>
    <x-select-filter placeholder="Cobertura" id="selectedCoverages">
        @foreach($coverageables as $coverageable)
            @if($coverageable->coverageable_type == 'App\Models\City' && isset($coverageable->coverageable->country))
                <option value="{{ $coverageable->id }}">{{ $coverageable->coverageable->name }} ({{ $coverageable->coverageable->country->name }})</option>
            @else
                <option value="{{ $coverageable->id }}">{{ $coverageable->coverageable->name }}</option>
            @endif
        @endforeach
    </x-select-filter>
</div>
