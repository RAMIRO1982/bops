<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use Livewire\Attributes\On;
use Livewire\Component;

class IndustrySegmentsRegistration extends Component
{
    public $segmentOptions = [];

    #[On('change-industry')]
    public function updateSegments($industryId): void
    {
        if ($industryId === null) {
            $this->segmentOptions = [];
        } else {
            $this->segmentOptions = Segment::query()->industry($industryId)->orderBy('name')->get();
        }

        $this->dispatch('update-segments', $this->segmentOptions);
    }

    public function render()
    {
        return view('livewire.industry-segments-registration', [
            'industries' => Industry::orderBy('name')->get()
        ]);
    }
}
