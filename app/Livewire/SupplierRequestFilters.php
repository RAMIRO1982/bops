<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use App\Models\Segment;
use Illuminate\Support\Collection;
use Livewire\Component;

class SupplierRequestFilters extends Component
{
    public $supplierRequests = [];
    public $segments = [];
    public $coverages = [];

    public function mount(): void
    {
        $this->supplierRequests = \App\Models\SupplierRequest::where('user_id', auth()->id())->get();
        $this->segments = Segment::orderBy('name')->get();
        $this->coverages = $this->orderCoverage();
    }

    private function orderCoverage(): Collection
    {
        $countries = Coverage::with('coverageable')
            ->where('coverageable_type', Country::class)
            ->get()
            ->sortBy('coverageable.name');

        $cities = Coverage::with('coverageable')
            ->where('coverageable_type', City::class)
            ->get()
            ->sortBy('coverageable.name');

        $coverages = [];
        Coverage::with('coverageable')
            ->where('coverageable_type', Continent::class)
            ->get()
            ->sortBy('coverageable.name')
            ->each(function ($continent) use ($countries, $cities, &$coverages) {
                $coverages[] = $continent;
                $countries->where('coverageable.continent_id', $continent->coverageable_id)
                    ->each(function ($country) use ($cities, &$coverages) {
                        $coverages[] = $country;
                        $coverages[] = $cities->where('coverageable.country_id', $country->coverageable_id);
                    });
            });

        return collect($coverages)->flatten(1);
    }

    public function render()
    {
        return view('livewire.supplier-request-filters');
    }
}
