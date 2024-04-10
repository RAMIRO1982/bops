<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class SellerCommunityTable extends Component
{
    use withPagination;

    #[Url]
    public $request_numbers = [];
    public $date_ranges = [];
    public $segments = [];
    public $coverages = [];
    public $perPage = 10;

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

    #[On('clear-filters')]
    public function clearFilters(): void
    {
        $this->date_ranges = [];
        $this->segments = [];
        $this->coverages = [];
    }

    public function render()
    {
        $supplierRequests = \App\Models\SupplierRequest::with('segments', 'coverages')
            ->when($this->request_numbers, function ($query) {
                $query->whereIn('id', $this->request_numbers);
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
            ->when($this->segments, function ($query) {
                $query->whereHas('segments', function ($query) {
                    $query->whereIn('segments.id', $this->segments);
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
            ->where('network_buyers', 1)
            ->orderBy('created_at', 'desc')
            ->cursorPaginate($this->perPage);

        return view('livewire.seller-community-table', [
            'supplierRequests' => $supplierRequests,
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }
}
