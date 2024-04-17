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
        $this->supplierRequests = \App\Models\SupplierRequest::where('user_id', auth()->id())->get();
        $this->segments = Segment::orderBy('name')->get();
        $this->coverages = Coverage::getAllSortedForFilter();
    }

    public function render()
    {
        return view('livewire.supplier-request-filters');
    }
}
