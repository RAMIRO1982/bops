<?php

namespace App\Livewire;

use App\Models\Segment;
use Livewire\Component;

class SegmentFilter extends Component
{
    public $services;

    public function render()
    {
        return view('livewire.segment-filter');
    }
}
