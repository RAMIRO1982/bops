<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Sale;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BuyerHomeTable extends Component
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
        $this->resetPage();
        $key = collect($this->$filter)->search($id);

        if ($key === false) {
            $this->$filter[] = $id;
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter): void
    {
        $this->resetPage();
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
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.buyer-home-table', [
            'suppliers' => Company::with('ratings', 'segments.industry')
                ->where('confirmed', 1)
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

                    $countryIds = [];
                    $continentIds = [];
                    Coverage::whereIn('id', $this->coverages)
                        ->get()
                        ->each(function ($coverage) use (&$countryIds, &$continentIds) {
                            if ($coverage->coverageable_type === Country::class) {
                                $countryIds[] = $coverage->coverageable_id;
                            } elseif ($coverage->coverageable_type === Continent::class) {
                                $continentIds[] = $coverage->coverageable_id;
                            }
                        });

                    $cities = City::whereIn('country_id', $countryIds)
                        ->orWhereHas('country', function ($query) use ($continentIds) {
                            $query->whereIn('continent_id', $continentIds);
                        })
                        ->pluck('id');

                    $coverageCities = Coverage::whereIn('coverageable_id', $cities)
                        ->where('coverageable_type', City::class)
                        ->pluck('id')
                        ->toArray();

                    $countries = Country::whereIn('continent_id', $continentIds)
                        ->pluck('id');

                    $coverageCountry = Coverage::whereIn('coverageable_id', $countries)
                        ->where('coverageable_type', Country::class)
                        ->pluck('id')
                        ->toArray();

                    $coverages = array_merge($this->coverages, $coverageCities, $coverageCountry);

                    $query->whereHas('coverages', function ($query) use ($coverages) {
                        $query->whereIn('coverages.id', $coverages);
                    });
                })
                ->when($this->foundations, function ($query) {
                    Foundation::with('searchConditions')
                        ->whereIn('id', $this->foundations)
                        ->get()
                        ->each(function ($foundation, $i) use ($query) {
                            $rawConditions = '';

                            $foundation->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '('.date('Y').' - foundation_year '.$searchCondition->condition.')';
                                });

                            if ($i === 0) {
                                $query->whereRaw($rawConditions);
                            } else {
                                $query->orWhereRaw($rawConditions);
                            }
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
                        ->each(function ($employee, $i) use ($query) {
                            $rawConditions = '';

                            $employee->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '(employees '.$searchCondition->condition.')';
                                });

                            if ($i === 0) {
                                $query->whereRaw($rawConditions);
                            } else {
                                $query->orWhereRaw($rawConditions);
                            }
                        });
                })
                ->when($this->sales, function ($query) {
                    Sale::with('searchConditions')
                        ->whereIn('id', $this->sales)
                        ->get()
                        ->each(function ($sale, $i) use ($query) {
                            $rawConditions = '';

                            $sale->searchConditions
                                ->each(function ($searchCondition) use (&$rawConditions) {
                                    if (!empty($rawConditions)) {
                                        $rawConditions .= ' AND ';
                                    }

                                    $rawConditions .= '(sales '.$searchCondition->condition.')';
                                });

                            if ($i === 0) {
                                $query->whereRaw($rawConditions);
                            } else {
                                $query->orWhereRaw($rawConditions);
                            }
                        });
                })
                ->when($this->certifications, fn($query) => $query->whereHas('certifications',
                    fn($query) => $query->whereIn('certifications.id', $this->certifications)))
                ->when($this->payments, fn($query) => $query->whereHas('payments',
                    fn($query) => $query->whereIn('payment_id', $this->payments)))
                ->when($this->activities, fn($query) => $query->whereHas('activities',
                    fn($query) => $query->whereIn('activities.id', $this->activities)))
                ->paginate(6)
        ]);
    }
}
