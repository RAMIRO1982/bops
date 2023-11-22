<div>
    <div class="flex mt-4">
        <div class="w-1/2 mr-4">
            <x-label for="company_name" value="{{ __('Company') }}"/>
            <x-input id="company_name" class="block mt-1 w-full" type="text" name="company_name"
                     wire:keyup.debounce="search" wire:model="companyName"
                     :value="old('company')" required autofocus autocomplete="off"/>

            <x-input id="company_id" type="hidden" name="company_id" :value="old('company_id')" wire:model="companyId"/>

            <div class="absolute z-50 bg-gray-500 text-xs rounded w-64 mt-2">
                <ul>
                    @foreach($companies as $company)
                        <li class="border-b border-gray-700">
                            <a href="#" wire:click.prevent="selectCompany({{ $company->id }}, '{{ $company->name }}')"
                               class="block hover:bg-gray-700 flex items-center transition easy-in-out duration-100 px-3 py-1 text-white">{{ $company->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="w-1/2">
            <x-label for="city" value="{{ __('City') }}"/>
            <x-input id="city" class="block mt-1 w-full" type="text" name="city"
                     :value="old('city')" required autofocus autocomplete="city"/>
        </div>
    </div>

    <div class="flex mt-4" x-data x-show="$wire.showServiceAndSegment" x-transition.opacity.duration.500ms>
        <div class="w-1/2 mr-4">
            <x-label for="service" value="{{ __('Industries') }}"/>
            <select id="service" name="service"
                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                <option></option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-1/2">
            <x-label for="segment" value="{{ __('Segments') }}"/>
            <x-input id="segment" class="block mt-1 w-full" type="text" name="segment"
                     :value="old('segment')" required autofocus autocomplete="segment"/>
        </div>
    </div>
</div>

