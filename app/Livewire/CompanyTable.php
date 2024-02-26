<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverageable;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Sale;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CompanyTable extends Component
{
    use WithPagination;

    public array $industries = [];
    public array $companies = [];
    public array $keywords = [];
    public array $segments = [];
    public array $locations = [];
    public array $coverages = [];
    public array $foundations = [];
    public array $company_types = [];
    public array $multinationals = [];
    public array $employees = [];
    public array $sales = [];
    public array $certifications = [];
    public array $payments = [];
    public array $activities = [];

    #[On('add-filter')]
    public function addFilter($id, $filter): void
    {
        $key = collect($this->$filter)->search($id);

        if ($key === false) {
            $this->$filter[] = $id;
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter): void
    {
        $key = collect($this->$filter)->search($id);

        if ($key !== false) {
            unset($this->{$filter}[$key]);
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
        $this->companies = [];
        $this->keywords = [];
        $this->industries = [];
        $this->segments = [];
        $this->locations = [];
        $this->coverages = [];
        $this->foundations = [];
        $this->company_types = [];
        $this->multinationals = [];
        $this->employees = [];
        $this->sales = [];
        $this->certifications = [];
        $this->payments = [];
        $this->activities = [];
    }

    public function render()
    {
        return view('livewire.company-table', [
            'suppliers' => Company::with('ratings', 'segments.industry')
                ->when($this->companies, function ($query) {
                    $query->whereIn('id', $this->companies);
                })
                ->when($this->keywords, function ($query) {
                    $query->whereHas('segments.keywords', function ($query) {
                        $query->whereIn('keywords.id', $this->keywords);
                    });
                })
                ->when($this->industries, function ($query) {
                    $query->whereHas('segments.industry', fn($query) => $query->whereIn('id', $this->industries));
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
                ->when($this->foundations, function ($query) {
                    Foundation::with('searchConditions')
                        ->whereIn('id', $this->foundations)
                        ->get()
                        ->each(function ($foundation) use ($query) {
                            $rawConditions = '';

                            $foundation->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '('.date('Y').' - foundation_year '.$searchCondition->condition.')';
                                });

                            $query->orWhereRaw($rawConditions);
                        });
                })
                ->when($this->company_types,
                    fn($query) => $query->whereIn('public', $this->company_types))
                ->when($this->multinationals,
                    fn($query) => $query->whereIn('multinational', $this->multinationals))
                ->when($this->employees, function ($query) {
                    Employee::with('searchConditions')
                        ->whereIn('id', $this->employees)
                        ->get()
                        ->each(function ($employee) use ($query) {
                            $rawConditions = '';

                            $employee->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '(employees '.$searchCondition->condition.')';
                                });

                            $query->orWhereRaw($rawConditions);
                        });
                })
                ->when($this->sales, function ($query) {
                    Sale::with('searchConditions')
                        ->whereIn('id', $this->sales)
                        ->get()
                        ->each(function ($sale) use ($query) {
                            $rawConditions = '';

                            $sale->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '(sales '.$searchCondition->condition.')';
                                });

                            $query->orWhereRaw($rawConditions);
                        });
                })
                ->when($this->certifications, fn($query) => $query->whereHas('certifications',
                    fn($query) => $query->whereIn('certifications.id', $this->certifications)))
                ->when($this->payments, fn($query) => $query->whereHas('payments',
                    fn($query) => $query->whereIn('payment_id', $this->payments)))
                ->when($this->activities, fn($query) => $query->whereHas('activities',
                    fn($query) => $query->whereIn('activities.id', $this->activities)))
                ->paginate(5)
        ]);
    }
}
