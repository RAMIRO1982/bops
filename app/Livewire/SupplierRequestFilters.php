<?php

namespace App\Livewire;

use App\Models\Coverage;
use App\Models\Segment;
use Livewire\Component;

class SupplierRequestFilters extends Component
{
    public $supplierRequests = [];
    public $segments = [];
    public $coverages = [];

    public function mount(): void
    {
        $this->supplierRequests = auth()->user()->supplierRequests;
        $this->segments = Segment::orderBy('name')->get();
        $this->coverages = Coverage::getAllSortedForFilter();
    }

    public function placeholder(): string
    {
        return view('livewire.placeholders.skeleton_supplier_requests_filters');
    }
    public function render()
    {
        return view('livewire.supplier-request-filters');
    }
}
