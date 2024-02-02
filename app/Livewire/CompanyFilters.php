<?php

namespace App\Livewire;

use App\Models\Certification;
use App\Models\City;
use App\Models\Coverageable;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\Service;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyFilters extends Component
{
    public $services;
    public $segments;
    public $locations;
    public $coverages;
    public $experiences;
    public $employees;
    public $certifications;
    public $payments;
    public $sales;

    public function mount(): void
    {
        $this->services = Service::orderBy('name')->get();
        $this->segments = Segment::orderBy('name')->get();
        $this->locations = City::has('locatedCompanies')->orderBy('name')->get();
        $this->coverages = Coverageable::getCoverages();
        $this->experiences = Experience::orderBy('detail')->get();
        $this->employees = Employee::all();
        $this->certifications = Certification::orderBy('name')->get();
        $this->payments = Payment::has('companies')->orderBy('detail')->get();
        $this->sales = Sale::orderBy('detail')->get();
    }

    #[On('set-selected-industries')]
    public function setSelectedIndustries($industries = null): void
    {
        $this->segments = Segment::when($industries, function ($query) use ($industries) {
            $query->whereIn('service_id', $industries);
        })
            ->orderBy('name')
            ->get();

        $this->dispatch('update-segments', $this->segments);
    }

    public function render()
    {
        return view('livewire.company-filters');
    }
}
