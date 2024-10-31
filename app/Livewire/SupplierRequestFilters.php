<?php

namespace App\Livewire;

use Livewire\Component;

class SupplierRequestFilters extends Component
{
    public $requestFilter = '';

    public $supplierRequests = [];

    public $segmentFilter = '';

    public $segments;

    public $coverageFilter = '';

    public $coverages;

    public function mount(): void
    {
        $this->supplierRequests = auth()->user()->supplierRequests;
    }

    public function updated($property): void
    {
        if (in_array($property, ['segmentFilter', 'coverageFilter', 'requestFilter'])) {
            $this->$property = '';
        }
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_supplier_requests_filters');
    }

    public function render()
    {
        return view('livewire.supplier_request.filters');
    }
}
