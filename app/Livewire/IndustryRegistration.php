<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use Livewire\Attributes\On;
use Livewire\Component;

class IndustryRegistration extends Component
{
    #[On('industry-id-updated')]
    public function getSegments($industryId): void
    {
        $segments = Segment::selectRaw("id as value, name as label")->where('industry_id', $industryId)->get();
        $this->dispatch('new-segments', $segments);
    }

    public function render()
    {
        $industries = Industry::orderBy('name')->get();

        return view('livewire.industry-registration', compact('industries'));
    }
}
