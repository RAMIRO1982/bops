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

    public array $industries = [];
    public array $selectedCompanies = [];
    public array $keywords = [];
    public array $segments = [];
    public array $locations = [];
    public array $coverages = [];
    public array $experiences = [];
    public array $companyTypes = [];
    public array $multinationals = [];
    public array $employees = [];
    public array $sales = [];
    public array $certifications = [];
    public array $payments = [];

    #[On('set-selected-industries')]
    public function setSelectedIndustries($industries): void
    {
        $this->industries = $industries;
        $this->segments = [];
    }

    #[On('set-selected-locations')]
    public function setSelectedLocations($locations): void
    {
        $this->locations = $locations;
    }

    #[On('set-selected-coverages')]
    public function setSelectedCoverages($coverages): void
    {
        $this->coverages = $coverages;
    }

    #[On('set-selected-experiences')]
    public function setSelectedExperiences($experiences): void
    {
        $this->experiences = $experiences;
    }

    #[On('set-selected-company-types')]
    public function setSelectedCompanyTypes($companyTypes): void
    {
        $this->companyTypes = $companyTypes;
    }

    #[On('set-selected-multinationals')]
    public function setSelectedMultinationals($multinationals): void
    {
        $this->multinationals = $multinationals;
    }

    #[On('set-selected-employees')]
    public function setSelectedEmployees($employees): void
    {
        $this->employees = $employees;
    }

    #[On('set-selected-sales')]
    public function setSelectedSales($sales): void
    {
        $this->sales = $sales;
    }

    #[On('set-selected-certifications')]
    public function setSelectedCertifications($certifications): void
    {
        $this->certifications = $certifications;
    }

    #[On('set-selected-payments')]
    public function setSelectedPayments($payments): void
    {
        $this->payments = $payments;
    }

    #[On('add-selected-company')]
    public function addSelectedCompany($id): void
    {
        if (!in_array($id, $this->selectedCompanies)) {
            $this->selectedCompanies[] = $id;
        }
    }

    #[On('remove-selected-company')]
    public function removeSelectedCompany($id): void
    {
        $key = collect($this->selectedCompanies)->search($id);

        if ($key !== false) {
            unset($this->selectedCompanies[$key]);
        }
    }

    #[On('add-selected-keyword')]
    public function addSelectedKeyword($id): void
    {
        if (!in_array($id, $this->keywords)) {
            $this->keywords[] = $id;
        }
    }

    #[On('remove-selected-keyword')]
    public function removeSelectedKeyword($id): void
    {
        $key = collect($this->keywords)->search($id);

        if ($key !== false) {
            unset($this->keywords[$key]);
        }
    }

    #[On('add-selected-segment')]
    public function addSelectedSegment($id, $notifyCombobox = false): void
    {
        if (!in_array($id, $this->segments)) {
            $this->segments[] = $id;
        }

        if ($notifyCombobox) {
            $this->dispatch('segment-selected', $id);
        }
    }

    #[On('remove-selected-segments')]
    public function removeSelectedSegments(): void
    {
        $this->segments = [];
    }

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->selectedCompanies = [];
        $this->keywords = [];
        $this->industries = [];
        $this->segments = [];
        $this->locations = [];
        $this->coverages = [];
        $this->experiences = [];
        $this->companyTypes = [];
        $this->multinationals = [];
        $this->employees = [];
        $this->sales = [];
        $this->certifications = [];
        $this->payments = [];
    }

    public function render()
    {
        return view('livewire.company-table', [
            'companies' => Company::with('ratings', 'segments.service')
                ->when($this->selectedCompanies, function ($query) {
                    $query->whereIn('id', $this->selectedCompanies);
                })
                ->when($this->keywords, function ($query) {
                    $query->whereHas('keywords', function ($query) {
                        $query->whereIn('keywords.id', $this->keywords);
                    });
                })
                ->when($this->industries, function ($query) {
                    $query->whereHas('segments.service', fn($query) => $query->whereIn('id', $this->industries));
                })
                ->when($this->segments, function ($query) {
                    $query->whereHas('segments', function ($query) {
                        $query->whereIn('segments.id', $this->segments);
                    });
                })
                ->when($this->locations, fn($query) => $query->whereHas('locations',
                    fn($query) => $query->whereIn('city_id', $this->locations)))
                ->when($this->coverages, function ($query) {
                    $coverageables = Coverageable::whereIn('id', $this->coverages)->get();

                    $cityCoverage = $coverageables
                        ->filter(function ($coverageable) {
                            return $coverageable->coverageable_type === City::class;
                        })
                        ->pluck('coverageable_id');

                    $countriesOfCityCoverage = Country::whereHas('cities', function ($query) use ($cityCoverage) {
                        $query->whereIn('id', $cityCoverage);
                    })->get()->pluck('id')->toArray();


                    $countryCoverage = $coverageables
                            ->filter(function ($coverageable) {
                                return $coverageable->coverageable_type === Country::class;
                            })
                            ->pluck('coverageable_id')
                            ->toArray()
                        + $countriesOfCityCoverage;

                    $continentsOfCountryCoverage = Continent::whereHas('countries',
                        function ($query) use ($countryCoverage) {
                            $query->whereIn('id', $countryCoverage);
                        })->get()->pluck('id')->toArray();

                    $continentCoverage = $coverageables
                            ->filter(function ($coverageable) {
                                return $coverageable->coverageable_type === Continent::class;
                            })
                            ->pluck('coverageable_id')
                            ->toArray()
                        + $continentsOfCountryCoverage;

                    $query
                        ->where(function ($query) use ($cityCoverage, $countryCoverage, $continentCoverage) {
                            $query
                                ->where(function ($query) use ($cityCoverage, $countryCoverage) {
                                    $query
                                        ->whereHas('cities', function ($query) use ($cityCoverage) {
                                            $query
                                                ->whereIn('coverageable_id', $cityCoverage)
                                                ->where('coverageable_type', City::class);
                                        })
                                        ->orWhereHas('countries', function ($query) use ($countryCoverage) {
                                            $query
                                                ->whereIn('coverageable_id', $countryCoverage)
                                                ->where('coverageable_type', Country::class);
                                        });
                                })
                                ->orWhereHas('continents', function ($query) use ($continentCoverage) {
                                    $query->whereIn('coverageable_id', $continentCoverage)
                                        ->where('coverageable_type', Continent::class);
                                });
                        });
                })
                ->when($this->experiences,
                    fn($query) => $query->whereIn('experience_id', $this->experiences))
                ->when($this->companyTypes,
                    fn($query) => $query->whereIn('public', $this->companyTypes))
                ->when($this->multinationals,
                    fn($query) => $query->whereIn('multinational', $this->multinationals))
                ->when($this->employees, fn($query) => $query->whereIn('employee_id', $this->employees))
                ->when($this->sales, fn($query) => $query->whereIn('sale_id', $this->sales))
                ->when($this->certifications, fn($query) => $query->whereHas('certifications',
                    fn($query) => $query->whereIn('certifications.id', $this->certifications)))
                ->when($this->payments, fn($query) => $query->whereHas('payments',
                    fn($query) => $query->whereIn('payment_id', $this->payments)))
                ->paginate(5)
        ]);
    }
}
