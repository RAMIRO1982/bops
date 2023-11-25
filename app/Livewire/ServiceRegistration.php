<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Service;
use Livewire\Attributes\On;
use Livewire\Component;

class ServiceRegistration extends Component
{
    #[On('service-id-updated')]
    public function getSegments($serviceId): void
    {
        $segments = Segment::selectRaw("id as value, name as label")->where('service_id', $serviceId)->get();
        $this->dispatch('new-segments', $segments);
    }

    public function render()
    {
        $services = Service::orderBy('name')->get();

        return view('livewire.service-registration', compact('services'));
    }
}
