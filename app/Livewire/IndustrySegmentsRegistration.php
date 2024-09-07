<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class IndustrySegmentsRegistration extends Component
{
    public $industry_id = '';
    public $segmentOptions = [];

    public function mount()
    {
        $this->segmentOptions = $this->getSegmentsOptions();
    }

    public function updatedIndustryId(): void
    {
        $this->segmentOptions = $this->getSegmentsOptions();
        $this->dispatch('update-segments', $this->segmentOptions);
    }

    private function getSegmentsOptions(): array|Collection
    {
        return empty($this->industry_id)
            ? []
            : Segment::query()->industry($this->industry_id)->orderBy('name')->get();
    }
    public function render()
    {
        return view('livewire.industry-segments-registration', [
            'industries' => Industry::orderBy('name')->get()
        ]);
    }
}
