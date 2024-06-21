<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\City;
use App\Models\Coverage;
use App\Models\Industry;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierHomeFilters extends Component
{
    public $industries = [];
    public $segments = [];
    public $selectedIndustries = [];
    public $locations = [];
    public $coverages = [];
    public $activities = [];

    public function mount(): void
    {
        $this->industries = Industry::orderBy('name')->get();
        $this->segments = Segment::orderBy('name')->get();
        $this->coverages = Coverage::getAllSortedForFilter();
        $this->activities = Activity::orderBy('order')->get();
        $this->locations = City::with('country')
            ->orderBy('priority', 'DESC')
            ->orderBy('name')
            ->get();
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_supplier_home_filters');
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
        return view('livewire.supplier-home-filters');
    }
}
