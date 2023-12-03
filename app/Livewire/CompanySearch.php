<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;

use App\Models\Coverageable;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CompanySearch extends Component
{
    use WithPagination;

    public string $search = '';

    #[Url(as: 'industrias')]
    public array $selectedServices = [];

    #[Url(as: 'segmentos')]
    public array $selectedSegments = [];

    #[Url(as: 'ubicaciones')]
    public array $selectedLocations = [];

    #[Url(as: 'coberturas')]
    public array $selectedCoverages = [];

    #[Url(as: 'anios-de-experiencia')]
    public array $selectedExperiences = [];

    #[Url(as: 'tipo-de-empresa')]
    public array $selectedCompanyTypes = [];

    #[Url(as: 'multinacionales')]
    public array $selectedMultinationals = [];

    #[Url(as: 'nro-de-empleados')]
    public array $selectedEmployees = [];

    #[Url(as: 'facturacion-anual')]
    public array $selectedSales = [];

    #[Url(as: 'certificaciones')]
    public array $selectedCertifications = [];

    #[Url(as: 'metodos-de-pago')]
    public array $selectedPayments = [];

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->search = '';
        $this->selectedServices = [];
        $this->selectedSegments = [];
        $this->selectedLocations = [];
        $this->selectedCoverages = [];
        $this->selectedExperiences = [];
        $this->selectedCompanyTypes = [];
        $this->selectedMultinationals = [];
        $this->selectedEmployees = [];
        $this->selectedSales = [];
        $this->selectedCertifications = [];
        $this->selectedPayments = [];
    }

    #[On('update-search')]
    public function updateSearch($search): void
    {
        $this->search = $search;
    }

    public function render()
    {
        return view('livewire.company-search', [
            'companies' => Company::with('ratings')
                ->when($this->selectedServices, function ($query) {
                    $query->whereHas('segments.service', fn($query) => $query->whereIn('id', $this->selectedServices));
                })
                ->when($this->selectedSegments, function ($query) {
                    $query->whereHas('segments', fn($query) => $query->whereIn('segments.id', $this->selectedSegments));
                })
                ->when($this->selectedLocations, fn($query) => $query->whereHas('locations',
                    fn($query) => $query->whereIn('city_id', $this->selectedLocations)))
                ->when($this->selectedCoverages, function ($query) {
                    $coverageables = Coverageable::whereIn('id', $this->selectedCoverages)->get();

                    $cityCoverage = $coverageables->filter(fn($coverageable
                    ) => $coverageable->coverageable_type === City::class)->pluck('coverageable_id')->toArray();

                    $countryCoverage = $coverageables->filter(fn($coverageable
                    ) => $coverageable->coverageable_type === Country::class)->pluck('coverageable_id')->toArray();

                    $continentCoverage = $coverageables->filter(fn($coverageable
                    ) => $coverageable->coverageable_type === Continent::class)->pluck('coverageable_id')->toArray();

                    $query->where(function ($query) use ($cityCoverage, $countryCoverage, $continentCoverage) {
                        $query->where(function ($query) use ($cityCoverage, $countryCoverage) {
                            $query->orWhereHas('cities', fn($query) => $query->whereIn('coverageable_id',
                                $cityCoverage)->where('coverageable_type', City::class))
                                ->orWhereHas('countries', fn($query) => $query->whereIn('coverageable_id',
                                    $countryCoverage)->where('coverageable_type', Country::class));
                        })
                            ->orWhereHas('continents', fn($query) => $query->whereIn('coverageable_id',
                                $continentCoverage)->where('coverageable_type', Continent::class));
                    });
                })
                ->when($this->selectedExperiences,
                    fn($query) => $query->whereIn('experience_id', $this->selectedExperiences))
                ->when($this->selectedCompanyTypes,
                    fn($query) => $query->whereIn('public', $this->selectedCompanyTypes))
                ->when($this->selectedMultinationals,
                    fn($query) => $query->whereIn('multinational', $this->selectedMultinationals))
                ->when($this->selectedEmployees, fn($query) => $query->whereIn('employee_id', $this->selectedEmployees))
                ->when($this->selectedSales, fn($query) => $query->whereIn('sale_id', $this->selectedSales))
                ->when($this->selectedCertifications, fn($query) => $query->whereHas('certifications',
                    fn($query) => $query->whereIn('certifications.id', $this->selectedCertifications)))
                ->when($this->selectedPayments, fn($query) => $query->whereHas('payments',
                    fn($query) => $query->whereIn('payment_id', $this->selectedPayments)))
                ->when($this->search, function ($query) {
                    return $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere(function ($query) {
                            $query->whereHas('keywords', fn($query) => $query->where('name', $this->search))
                                ->orWhereHas('segments', fn($query) => $query->where('name', $this->search));
                        });

                })
                ->paginate(5)
        ]);
    }
}
