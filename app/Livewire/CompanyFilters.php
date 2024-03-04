<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Certification;
use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use App\Models\Coverageable;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Foundation;
use App\Models\Industry;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Segment;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyFilters extends Component
{
    public $industries;
    public $segments;
    public $selectedIndustries = [];
    public $locations;
    public $coverages;
    public $foundations;
    public $employees;
    public $certifications;
    public $payments;
    public $sales;
    public $activities;

    public function mount(): void
    {
        $this->industries = Industry::orderBy('name')->get();
        $this->segments = Segment::orderBy('name')->get();
        $this->locations = City::with('country')->orderBy('name')->get();
        $this->coverages = $this->orderCoverage();
        $this->foundations = Foundation::orderBy('order')->get();
        $this->employees = Employee::orderBy('order')->get();
        $this->certifications = Certification::orderBy('name')->get();
        $this->payments = Payment::has('companies')->orderBy('detail')->get();
        $this->sales = Sale::orderBy('order')->get();
        $this->activities = Activity::orderBy('order')->get();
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

    #[On('add-filter')]
    public function addFilter($id, $filter, $class): void
    {
        if ($class == 'Industry') {
            $key = collect($this->selectedIndustries)->search($id);

            if ($key === false) {
                $this->selectedIndustries[] = $id;

                $segments = Segment::when($this->selectedIndustries, function ($query) {
                    $query->whereIn('industry_id', $this->selectedIndustries);
                })
                    ->orderBy('name')
                    ->get();

                $this->dispatch('segments-updated', $segments->pluck('name', 'id')->toArray());
            }
        }
    }

    #[On('remove-filter')]
    public function removeFilter($id, $filter, $class): void
    {
        if ($class == 'Industry') {
            $key = collect($this->selectedIndustries)->search($id);

            if ($key !== false) {
                unset($this->selectedIndustries[$key]);

                $segments = Segment::when($this->selectedIndustries, function ($query) {
                    $query->whereIn('industry_id', $this->selectedIndustries);
                })
                    ->orderBy('name')
                    ->get();

                $this->dispatch('segments-updated', $segments->pluck('name', 'id')->toArray());
            }
        }
    }

    public function render()
    {
        return view('livewire.company-filters');
    }
}
