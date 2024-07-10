<?php

namespace App\Livewire;

use App\Models\Coverage;
use App\Models\Segment;
use Livewire\Component;

class CommunityFilters extends Component
{
    public $segments = [];

    public function mount(): void
    {
        $this->segments = Segment::orderBy('name')->get();
    }

    public function placeholder()
    {
        return view('livewire.placeholders.skeleton_buyer_community_filters');
    }

    public function render()
    {
        return view('livewire.community-filters');
    }
}
