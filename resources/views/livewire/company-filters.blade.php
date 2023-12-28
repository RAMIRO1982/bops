<div>
    <div class="flex items-center">
        <span wire:ignore>
            <x-select-filter placeholder="Industria" id="selectedServices">
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </x-select-filter>
        </span>

        <x-select-filter placeholder="Segmento" id="selectedSegments">
            @foreach($segments as $segment)
                <option wire:key="{{ $segment->id }}" value="{{ $segment->id }}">{{ $segment->name }}</option>
            @endforeach
        </x-select-filter>

        <span wire:ignore>
            <x-select-filter placeholder="Ubicaciones" id="selectedLocations">
                @foreach($locations as $city)
                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                @endforeach
            </x-select-filter>
        </span>

        <span wire:ignore>
            <x-select-filter placeholder="Cobertura" id="selectedCoverages">
                @foreach($coverages as $coverageable)
                    @if($coverageable->coverageable_type == 'App\Models\City' && isset($coverageable->coverageable->country))
                        <option value="{{ $coverageable->id }}">{{ $coverageable->coverageable->name }}
                            ({{ $coverageable->coverageable->country->name }})
                        </option>
                    @else
                        <option value="{{ $coverageable->id }}">{{ $coverageable->coverageable->name }}</option>
                    @endif
                @endforeach
            </x-select-filter>
        </span>

        <span wire:ignore>
            <x-select-filter placeholder="Años en mercado" id="selectedExperiences">
                @foreach($experiences as $experience)
                    <option value="{{ $experience->id }}">{{ $experience->detail }}</option>
                @endforeach
            </x-select-filter>
        </span>

        <button @click="otherFilters=!otherFilters" :class="{'ring-2' : otherFilters === true}"
                class="min-w-max bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 rounded inline-flex items-center mr-3 font-medium text-xs uppercase transition ease-in-out duration-150 h-9">
            <svg :class="{'hidden' : otherFilters === true}"
                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                 class="fill-current w-6 h-6 mr-2">
                <path
                    d="M8 7C8.55228 7 9 7.44772 9 8V16C9 16.5523 8.55228 17 8 17C7.44772 17 7 16.5523 7 16V8C7 7.44772 7.44772 7 8 7Z"
                    fill="#000000"/>
                <path
                    d="M17 16V8C17 7.44772 16.5523 7 16 7C15.4477 7 15 7.44772 15 8V16C15 16.5523 15.4477 17 16 17C16.5523 17 17 16.5523 17 16Z"
                    fill="#000000"/>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M6.44444 2C3.98985 2 2 3.98985 2 6.44444V17.5556C2 20.0102 3.98985 22 6.44444 22H17.5556C20.0102 22 22 20.0102 22 17.5556V6.44444C22 3.98985 20.0102 2 17.5556 2H6.44444ZM17.5556 4H6.44444C5.09442 4 4 5.09442 4 6.44444V17.5556C4 18.9056 5.09442 20 6.44444 20H17.5556C18.9056 20 20 18.9056 20 17.5556V6.44444C20 5.09442 18.9056 4 17.5556 4Z"
                      fill="#000000"/>
                <path
                    d="M16 14.75C16.9665 14.75 17.75 13.9665 17.75 13C17.75 12.0335 16.9665 11.25 16 11.25C15.0335 11.25 14.25 12.0335 14.25 13C14.25 13.9665 15.0335 14.75 16 14.75ZM8 12.75C8.9665 12.75 9.75 11.9665 9.75 11C9.75 10.0335 8.9665 9.25 8 9.25C7.0335 9.25 6.25 10.0335 6.25 11C6.25 11.9665 7.0335 12.75 8 12.75Z"
                    fill="white" stroke="#000000" stroke-width="1.5"/>
            </svg>
            <svg :class="{'hidden' : otherFilters === false}"
                 xmlns="http://www.w3.org/2000/svg" fill="#000000" class="fill-current w-6 h-6 mr-2"
                 viewBox="0 0 96 96">
                <g>
                    <path
                        d="M48,0A48,48,0,1,0,96,48,48.0512,48.0512,0,0,0,48,0Zm0,84A36,36,0,1,1,84,48,36.0393,36.0393,0,0,1,48,84Z"/>
                    <path d="M60,42H36a6,6,0,0,0,0,12H60a6,6,0,0,0,0-12Z"/>
                </g>
            </svg>
            <span>Otros filtros</span>
        </button>

        <button
            @click="$dispatch('clear-filters'); search=''; clearServices(); clearSegments(); clearLocations(); clearCoverages(); clearExperiences(); clearCompanyTypes(); clearMultinationals(); clearEmployees(); clearSales(); clearCertifications(); clearPayments();"
            class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 rounded inline-flex items-center font-medium text-xs uppercase transition ease-in-out duration-150 h-9">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                 class="fill-current w-6 h-6 mr-2"
                 id="Layer_1" viewBox="0 0 328.498 328.498" xml:space="preserve">
                    <g id="XMLID_1335_">
                        <g id="XMLID_1336_">
                            <g id="XMLID_1337_">
                                <path id="XMLID_44_" style="fill:#00969B;"
                                      d="M167.2,173.663L167.2,173.663l-57.276-57.276L13.01,213.301     c-4.013,4.013-4.013,10.52,0,14.533l68.923,68.923c1.927,1.927,4.541,3.01,7.267,3.01h68.979c6.528,0,12.789-2.593,17.405-7.21     l55.255-55.255l0,0L167.2,173.663z"/>
                                <path id="XMLID_1338_" style="fill:#1F2C47;"
                                      d="M158.179,309.768H89.2c-5.416,0-10.508-2.109-14.338-5.938L5.939,234.906     C2.109,231.076,0,225.984,0,220.568c0-5.417,2.11-10.509,5.94-14.339l103.984-103.984l135.057,135.058l-62.325,62.327     C176.118,306.167,167.426,309.768,158.179,309.768z M109.925,130.529l-89.843,89.844c-0.031,0.031-0.082,0.081-0.082,0.195     s0.052,0.165,0.082,0.195l68.923,68.923c0.052,0.053,0.121,0.081,0.195,0.081h68.979c3.904,0,7.575-1.52,10.335-4.28     l48.185-48.185L109.925,130.529z"/>
                            </g>
                            <g id="XMLID_1341_">
                                <path id="XMLID_1342_" style="fill:#1F2C47;"
                                      d="M230.84,251.445L95.782,116.388l91.719-91.719     c3.829-3.829,8.921-5.938,14.338-5.938c5.416,0,10.508,2.108,14.338,5.938l106.382,106.382c3.83,3.83,5.939,8.922,5.939,14.338     c0,5.417-2.11,10.509-5.94,14.339L230.84,251.445z M124.067,116.388L230.84,223.161l77.576-77.577     c0.031-0.03,0.081-0.081,0.082-0.195c0-0.114-0.052-0.165-0.082-0.195L202.034,38.812c-0.03-0.03-0.081-0.081-0.195-0.081h-0.001     c-0.113,0-0.163,0.05-0.193,0.08L124.067,116.388z"/>
                            </g>
                        </g>
                        <g id="XMLID_1345_">
                            <rect id="XMLID_1346_" x="88.934" y="289.758" style="fill:#1F2C47;" width="148.906"
                                  height="20"/>
                        </g>
                        <g id="XMLID_1347_">
                            <rect id="XMLID_1348_" x="256.249" y="289.758" style="fill:#1F2C47;" width="32"
                                  height="20"/>
                        </g>
                    </g>
                </svg>
            <span>Limpiar filtros</span>
        </button>
    </div>
    <div x-cloak x-show="otherFilters" class="mt-2 flex" x-transition.duration.500ms>
        <span wire:ignore>
        <x-select-filter placeholder="Tipo de Empresa" id="selectedCompanyTypes">
            <option value="1">Pública</option>
            <option value="0">Privada</option>
        </x-select-filter>
        </span>
        <span wire:ignore>
        <x-select-filter placeholder="Multinacional" id="selectedMultinationals">
            <option value="1">Sí</option>
            <option value="0">No</option>
        </x-select-filter>
        </span>
        <span wire:ignore>
        <x-select-filter placeholder="Nro de empleados" id="selectedEmployees">
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->detail }}</option>
            @endforeach
        </x-select-filter>
        </span>
        <span wire:ignore>
        <x-select-filter placeholder="Ventas (USD)" id="selectedSales">
            <option value="<10.000"><10.000</option>
            <option value="10.000 a 100.000">10.000 a 100.000</option>
            <option value="100.000 a 500.000">100.000 a 500.000</option>
            <option value="500.000 a 1.000.000">500.000 a 1.000.000</option>
            <option value="1.000.000 a 5.000.000">1.000.000 a 5.000.000</option>
            <option value="Mayor a 5M">Mayor a 5M</option>
        </x-select-filter>
        </span>
        <span wire:ignore>
        <x-select-filter placeholder="Certificaciones" id="selectedCertifications">
            @foreach($certifications as $certification)
                <option value="{{ $certification->id }}">{{ $certification->name }}</option>
            @endforeach
        </x-select-filter>
        </span>
        <span wire:ignore>
        <x-select-filter placeholder="Término de pagos" id="selectedPayments">
            @foreach($payments as $payment)
                <option value="{{ $payment->id }}">{{ $payment->detail }}</option>
            @endforeach
        </x-select-filter>
        </span>
    </div>
</div>
@push('js')
    <script>
        document.addEventListener('livewire:initialized', () => {

            selectedServices.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-industries', {industries: e.value});

                @this.
                call('setSelectedServices', e.value).then(function () {
                    const selectedSegments = new Select(document.getElementById('selectedSegments'));

                    window.clearSegments = function () {
                        selectedSegments.setValue('');
                    };

                    document.getElementById('selectedSegments').addEventListener('valueChange.te.select', (e) => {
                        Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-segments', {segments: e.value})
                    });
                });
            });

            selectedSegments.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-segments', {segments: e.value})
            });

            selectedLocations.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-locations', {locations: e.value})
            });

            selectedCoverages.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-coverages', {coverages: e.value})
            });

            selectedExperiences.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-experiences', {experiences: e.value})
            });

            selectedCompanyTypes.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-company-types', {companyTypes: e.value})
            });

            selectedMultinationals.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-multinationals', {multinationals: e.value})
            });

            selectedEmployees.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-employees', {employees: e.value})
            });

            selectedSales.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-sales', {sales: e.value})
            });

            selectedCertifications.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-certifications', {certifications: e.value})
            });

            selectedPayments.addEventListener('valueChange.te.select', (e) => {
                Livewire.dispatchTo('CompanyTable', 'company-table', 'set-selected-payments', {payments: e.value})
            });
        });
    </script>
@endpush
