<?php

namespace App\Livewire;

use Livewire\Component;

class SupplierRequestFilters extends Component
{
    public $supplierRequests = [];
    public $segments;
    public $coverages;

    public function mount(): void
    {
        $this->supplierRequests = auth()->user()->supplierRequests;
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
