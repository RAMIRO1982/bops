<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\City;
use App\Models\Industry;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class SellerHomeFilters extends Component
{
    public $industryFilter = '';
    public $selectedIndustries = [];
    public $industries = [];

    public $segmentFilter = '';
    public $segments = [];

    public $locationFilter = '';
    public $locations = [];

    public $coverageFilter = '';
    public $coverages;

    public $activityFilter = '';
    public $activities = [];

    public $requestTypeFilter = '';

    public function mount(): void
    {
        $this->industries = Industry::orderBy('name')->get();
        $this->activities = Activity::orderBy('order')->get();
        $this->locations = City::with('country')
            ->orderBy('priority', 'DESC')
            ->orderBy('name')
            ->get();
    }

    public function updated($property): void
    {
        if (in_array($property, ['industryFilter', 'segmentFilter', 'locationFilter', 'coverageFilter', 'activityFilter', 'requestTypeFilter'])) {
            $this->$property = '';
        }
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_seller_home_filters');
    }

    #[On('add-filter')]
    public function addFilter($id, $filter, $class): void
    {
        if ($class == 'Industry') {
            $key = collect($this->selectedIndustries)->search($id);

            if ($key === false) {
                $this->selectedIndustries[] = $id;

                $this->segments = Segment::when($this->selectedIndustries, function ($query) {
                    $query->whereIn('industry_id', $this->selectedIndustries);
                })
                    ->orderBy('name')
                    ->get();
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

                $this->segments = Segment::when($this->selectedIndustries, function ($query) {
                        $query->whereIn('industry_id', $this->selectedIndustries);
                    })
                    ->orderBy('name')
                    ->get();
            }
        }
    }

    public function render()
    {
        return view('livewire.seller-home-filters');
    }
}
