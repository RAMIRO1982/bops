<div>

    <div class="flex flex-row items-center mb-1">
        @foreach($selectedCompanies as $company)
            @if($company)
                <button type="button"
                        class="border border-gray-600  rounded-lg text-sm p-1 text-center inline-flex items-center mb-2 bg-gray-300 mr-2">
                    <span class="font-extralight pr-1">Company: </span><span
                        class="font-bold">{{ $company->name }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" x-data="{fill: '#000000'}" :fill="fill"
                         @mouseenter="fill = 'red'" @mouseleave="fill = '#000000'"
                         wire:click="removeCompany({{ $company->id }})"
                         viewBox="-1.7 0 20.4 20.4" class="cf-icon-svg h-5 w-5 ml-1 focus:bg-red-600">
                        <title>Remove company</title>
                        <path
                            d="M16.417 10.283A7.917 7.917 0 1 1 8.5 2.366a7.916 7.916 0 0 1 7.917 7.917zm-6.804.01 3.032-3.033a.792.792 0 0 0-1.12-1.12L8.494 9.173 5.46 6.14a.792.792 0 0 0-1.12 1.12l3.034 3.033-3.033 3.033a.792.792 0 0 0 1.12 1.119l3.032-3.033 3.033 3.033a.792.792 0 0 0 1.12-1.12z"/>
                    </svg>
                </button>
            @endif
        @endforeach

        @foreach($keywords as $keyword)
            @if($keyword)
                <button type="button" wire:key="{{ $keyword->id }}"
                        class="border border-gray-600  rounded-lg text-sm p-1 text-center inline-flex items-center mb-2 bg-gray-300 mr-2">
                    <span class="font-extralight pr-1">Keyword: </span><span
                        class="font-bold">{{ $keyword->name }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" x-data="{fill: '#000000'}" :fill="fill"
                         @mouseenter="fill = 'red'" @mouseleave="fill = '#000000'"
                         wire:click="removeKeyword({{ $keyword->id }})"
                         viewBox="-1.7 0 20.4 20.4" class="cf-icon-svg h-5 w-5 ml-1 focus:bg-red-600">
                        <title>Remove keyword</title>
                        <path
                            d="M16.417 10.283A7.917 7.917 0 1 1 8.5 2.366a7.916 7.916 0 0 1 7.917 7.917zm-6.804.01 3.032-3.033a.792.792 0 0 0-1.12-1.12L8.494 9.173 5.46 6.14a.792.792 0 0 0-1.12 1.12l3.034 3.033-3.033 3.033a.792.792 0 0 0 1.12 1.119l3.032-3.033 3.033 3.033a.792.792 0 0 0 1.12-1.12z"/>
                    </svg>
                </button>
            @endif
        @endforeach
    </div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3 w-60">
                    Nombre Comercial
                </th>
                <th scope="col" class="px-6 py-3 w-60">
                    Descripción
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Industría
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Segmento
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Ubicaciones
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Cobertura
                </th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($companies as $i => $company)
                <tr class="border-b dark:bg-gray-800 dark:border-gray-700 {{ $i % 2 ? 'bg-white ' : 'bg-gray-50' }}"
                    wire:key="{{ $company->id }}">
                    <th scope="row"
                        class="px-6 py-4 mr-5 font-medium text-gray-900 whitespace-nowrap dark:text-white truncate capitalize"
                        title="{{ $company->name }}">{{ $company->name }}
                    </th>
                    <td class="px-6 py-4 ml-6 overflow-auto">{!! $company->description !!}</td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc">
                            @foreach($company->segments as $segment)
                                @if(isset($segment->service))
                                    <li>{{ $segment->service->name }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc">
                            @foreach($company->segments as $segment)
                                <li>{{ $segment->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($company->locations as $city)
                                <li>{{ $city->name }} ({{ $city->country->name }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($company->cities as $city)
                                <li>{{ $city->name }} ({{ $city->country->name }})</li>
                            @endforeach
                            @foreach($company->countries as $country)
                                <li>{{ $country->name }}</li>
                            @endforeach
                            @foreach($company->continents as $continent)
                                <li>{{ $continent->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="items-center">
                        <livewire:company-rating :company="$company" wire:key="{{ $company->id }}"/>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center">No hay resultados</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="px-6 py-5">
            {{ $companies->links() }}
        </div>
    </div>
</div>
@push('js')
    <script>
        document.addEventListener('livewire:initialized', () => {

            selectedServices.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedServices', e.value);
            });

            selectedSegments.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedSegments', e.value);
            });

            selectedLocations.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedLocations', e.value);
            });

            selectedCoverages.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedCoverages', e.value);
            });

            selectedExperiences.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedExperiences', e.value);
            });

            selectedCompanyTypes.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedCompanyTypes', e.value);
            });

            selectedMultinationals.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedMultinationals', e.value);
            });

            selectedEmployees.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedEmployees', e.value);
            });

            selectedSales.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedSales', e.value);
            });

            selectedCertifications.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedCertifications', e.value);
            });

            selectedPayments.addEventListener('valueChange.te.select', (e) => {
                @this.
                set('selectedPayments', e.value);
            });
        })
        ;
    </script>
@endpush
