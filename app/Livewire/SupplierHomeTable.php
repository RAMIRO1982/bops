<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierHomeTable extends Component
{
    use WithPagination;

    public array $companies = [];
    public array $industries = [];
    public array $keywords = [];
    public array $segments = [];
    public array $locations = [];
    public array $coverages = [];
    public array $activities = [];
    public array $date_ranges = [];
    public array $request_types = [];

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
        $this->activities = [];
        $this->date_ranges = [];
        $this->request_types = [];
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.supplier-home-table', [
            'supplierRequests' => \App\Models\SupplierRequest::with('user.company', 'segments')
                ->when($this->companies, function ($query) {
                    $query->whereHas('user', function ($query) {
                        $query->whereIn('company_id', $this->companies);
                    });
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
                ->when($this->locations, function ($query) {
                    $query->whereHas('user.company.locations',function($query) {
                        $query->whereIn('city_id', $this->locations);
                    });
                })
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
                ->when($this->activities, function ($query) {
                    $query->whereHas('activities',function($query) {
                        $query->whereIn('activities.id', $this->activities);
                    });
                })
                ->when($this->date_ranges, function ($query) {
                    $query->where(function ($query) {
                        collect($this->date_ranges)->each(function ($dateRange, $i) use ($query) {
                            $dates = explode(' - ', $dateRange);
                            $dateRanges = [
                                \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay(),
                                \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()
                            ];
                            if($i === 0) {
                                $query->whereBetween('created_at', $dateRanges);
                            } else {
                                $query->orWhereBetween('created_at', $dateRanges);
                            }
                        });
                    });
                })
                ->when($this->request_types, fn($query) => $query->whereIn('request_type', $this->request_types))
                ->orderBy('created_at', 'desc')
                ->paginate(5)
        ]);
    }
}
