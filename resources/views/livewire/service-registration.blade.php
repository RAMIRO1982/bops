<div class="w-1/2 mr-4">
    <x-label for="services" value="{{ __('Industries') }}"/>
    <select id="services" name="services"
            x-on:change="$dispatch('service-id-updated', { serviceId: $el.value })"
            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
        <option></option>
        @foreach($services as $service)
            <option value="{{ $service->id }}">{{ $service->name }}</option>
        @endforeach
    </select>
</div>

