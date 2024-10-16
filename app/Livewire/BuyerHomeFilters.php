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

    public $companyTypeFilter = '';
    public $multinationalFilter = '';

    public $employeeFilter = '';
    public $employees = [];

    public $saleFilter = '';
    public $sales = [];

    public $certificationFilter = '';
    public $certifications = [];

    public $paymentFilter = '';
    public $payments = [];

    public $foundationFilter = '';
    public $foundations = [];

    public function mount(): void
    {
        $this->industries = Industry::orderBy('name')->get();
        $this->locations = City::orderBy('priority', 'DESC')->orderBy('name')->get();
        $this->foundations = Foundation::orderBy('order')->get();
        $this->employees = Employee::orderBy('order')->get();
        $this->certifications = Certification::where('verified', true)->orderBy('name')->get();
        $this->payments = Payment::orderBy('detail')->get();
        $this->sales = Sale::orderBy('order')->get();
        $this->activities = Activity::orderBy('order')->get();
    }

    public function updated($property): void
    {
        if (in_array($property, ['industryFilter', 'segmentFilter', 'locationFilter', 'coverageFilter', 'activityFilter', 'companyTypeFilter', 'multinationalFilter', 'employeeFilter', 'saleFilter', 'certificationFilter', 'paymentFilter', 'foundationFilter'])) {
            $this->$property = '';
        }
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_buyer_home_filters');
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
        return view('livewire.buyer-home-filters');
    }
}
