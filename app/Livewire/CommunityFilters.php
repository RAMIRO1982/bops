<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class CommunityFilters extends Component
{
    public $segmentFilter = '';
    public $segments;

    public $coverageFilter = '';
    public $coverages;

    public $myInterestsCategories = false;
    public $mySegments = false;

    public function placeholder()
    {
        return view('livewire.placeholders.skeleton_buyer_community_filters');
    }

    public function updated($property): void
    {
        if (in_array($property, ['segmentFilter', 'coverageFilter'])) {
            $this->$property = '';
        }
    }

    public function render()
    {
        return view('livewire.community-filters');
    }
}
