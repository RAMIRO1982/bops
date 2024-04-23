<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Certification;
use App\Models\City;
use App\Models\Coverage;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Industry;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class BuyerHomeFilters extends Component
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
        $this->locations = City::orderBy('name')->get();
        $this->coverages = Coverage::getAllSortedForFilter();
        $this->foundations = Foundation::orderBy('order')->get();
        $this->employees = Employee::orderBy('order')->get();
        $this->certifications = Certification::orderBy('name')->get();
        $this->payments = Payment::orderBy('detail')->get();
        $this->sales = Sale::orderBy('order')->get();
        $this->activities = Activity::orderBy('order')->get();
    }

    public function placeholder(): string
    {
        return <<<'HTML'
            <div class="w-full">
                <div class="animate-pulse flex space-x-4">
                    <div class="flex-1 space-y-6">
                        <div class="space-y-3">
                            <div class="grid grid-cols-7 gap-4">
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        HTML;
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
        return view('livewire.buyer-home-filters');
    }
}
