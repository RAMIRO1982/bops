<?php

namespace App\Livewire;

use Livewire\Component;

class CommunityFilters extends Component
{
    public $segments;
    public $coverages;

    public function placeholder()
    {
        return view('livewire.placeholders.skeleton_buyer_community_filters');
    }

    public function render()
    {
        return view('livewire.community-filters');
    }
}
