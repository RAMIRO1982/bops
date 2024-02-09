<?php

namespace App\Livewire;

use App\Models\Industry;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class ServiceRegistration extends Component
{
    #[On('industry-id-updated')]
    public function getSegments($serviceId): void
    {
        $segments = Segment::selectRaw("id as value, name as label")->where('industry_id', $serviceId)->get();
        $this->dispatch('new-segments', $segments);
    }

    public function render()
    {
        $industries = Industry::orderBy('name')->get();

        return view('livewire.industry-registration', compact('industries'));
    }
}
