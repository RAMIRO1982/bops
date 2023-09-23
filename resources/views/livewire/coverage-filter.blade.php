<div>
    <x-select-filter placeholder="Cobertura" id="selectedCoverages">
        @foreach($coverages as $coverage)
            @if(class_basename($coverage) == 'City')
                <option value="{{ $coverage->id }}">{{ $coverage->name }} ({{ $coverage->country->name }})</option>
            @else
                <option value="{{ $coverage->id }}">{{ $coverage->name }}</option>
            @endif{{ class_basename($coverage) }}
        @endforeach
    </x-select-filter>
</div>
