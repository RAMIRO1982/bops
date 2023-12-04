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
        });
    </script>
@endpush
