<?php

namespace App\Livewire;

use App\Models\Coverage;
use App\Models\Segment;
use Livewire\Component;

class CommunityFilters extends Component
{
    public $supplierRequests = [];
    public $segments = [];
    public $coverages = [];

    public function mount(): void
    {
        $this->supplierRequests = \App\Models\SupplierRequest::all();
        $this->segments = Segment::orderBy('name')->get();
        $this->coverages = Coverage::getAllSortedForFilter();
    }

    public function render()
    {
        return view('livewire.community-filters');
    }
}
