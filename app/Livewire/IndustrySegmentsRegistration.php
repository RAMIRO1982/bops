<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use Livewire\Attributes\On;
use Livewire\Component;

class IndustrySegmentsRegistration extends Component
{
    public $industry_id = '';
    public $segmentOptions = [];

    public function mount(): void
    {
        if(!empty($this->industry_id)) {
            $this->segmentOptions = Segment::query()->industry($this->industry_id)->orderBy('name')->get();
        }
    }

    #[On('change-industry-id')]
    public function updateSegments($industryId): void
    {
        if ($industryId === '') {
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
