<div>
    <x-label for="company" value="{{ __('Company') }}"/>
    <x-input id="company" class="block mt-1 w-full" type="text" name="company"
             wire:keyup.debounce="search" wire:model="companyName"
             :value="old('company')" required autofocus autocomplete="off"/>

    <x-input type="hidden" name="company_id" :value="old('company_id') ?? $companyId"
             wire:model="companyId"/>

    <div class="absolute z-50 bg-gray-500 text-xs rounded w-64 mt-2">
        <ul>
            @foreach($companies as $company)
                <li class="border-b border-gray-700">
                    <a href="#"
                       wire:click.prevent="selectCompany({{ $company->id }}, '{{ $company->name }}')"
                       class="block hover:bg-gray-700 flex items-center transition easy-in-out duration-100 px-3 py-1 text-white">{{ $company->name }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

