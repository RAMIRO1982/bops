<div>
    <x-select-filter placeholder="Industria" id="selectedServices">
        @foreach($services as $service)
            <option value="{{ $service->id }}">{{ $service->name }}</option>
        @endforeach
    </x-select-filter>
</div>
