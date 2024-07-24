<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CommunityFilters extends Component
{
    public $segments;
    public $coverages;
    public $myInterestsCategories = false;
    public $mySegments = false;

    public function placeholder()
    {
        return view('livewire.placeholders.skeleton_buyer_community_filters');
    }

    public function render()
    {
        return view('livewire.community-filters');
    }
}
