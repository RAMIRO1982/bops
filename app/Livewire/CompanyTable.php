<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;

use App\Models\Coverageable;
use App\Models\Keyword;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use phpDocumentor\Reflection\Types\Collection;

class CompanyTable extends Component
{
    use WithPagination;

    public array $selectedCompanies = [];
    public array $keywords = [];

    #[Url(as: 'industrias')]
    public array $selectedServices = [];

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

    #[On('select-company')]
    public function selectCompany($id): void
    {
        $this->selectedCompanies[] = Company::find($id);
    }

    public function removeCompany($id): void
    {
        foreach ($this->selectedCompanies as $key => $company) {
            if ($company->id === $id) {
                unset($this->selectedCompanies[$key]);
            }
        }
    }

    #[On('select-keyword')]
    public function selectKeyword($id): void
    {
        $this->keywords[] = Keyword::find($id);
    }

    public function removeKeyword($id): void
    {
        foreach ($this->keywords as $key => $keyword) {
            if ($keyword->id === $id) {
                unset($this->keywords[$key]);
            }
        }
    }

    #[On('select-segment')]
    public function selectSegment($id): void
    {
        if (!in_array($id, $this->selectedSegments)) {
            $this->selectedSegments[] = $id;
        }

        $this->dispatch('segment-selected', $id);
    }

    public function render()
    {
        return view('livewire.company-table', [
            'companies' => Company::with('ratings')
                ->when($this->selectedCompanies, function ($query) {
                    $companies = collect($this->selectedCompanies)->filter()
                        ->map(function (Company $company) {
                            return $company->id;
                        });

                    if ($companies->count() > 0) {
                        $query->whereIn('id', $companies);
                    }
                })
                ->when($this->keywords, function ($query) {
                    $query->whereHas('keywords', function ($query) {
                        $keywords = collect($this->keywords)->filter()
                            ->map(function (Keyword $keyword) {
                                return $keyword->id;
                            });

                        if ($keywords->count() > 0) {
                            $query->whereIn('keywords.id', $keywords);
                        }
                    });
                })
                ->when($this->selectedServices, function ($query) {
                    $query->whereHas('segments.service', fn($query) => $query->whereIn('id', $this->selectedServices));
                })
                ->when($this->selectedSegments, function ($query) {
                    $query->whereHas('segments', function ($query) {
                        $query->whereIn('segments.id', $this->selectedSegments);
                    });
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
                ->paginate(5)
        ]);
    }
}
