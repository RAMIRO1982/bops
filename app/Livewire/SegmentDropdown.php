<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class SegmentDropdown extends Component
{
    public $options = [];
    public $industry_id = null;

    public function mount()
    {
        $this->options = $this->getSegmentsOptions();
    }

    #[On('industry-changed')]
    public function updatedIndustryId($id): void
    {
        $this->industry_id = $id;
        $this->options = $this->getSegmentsOptions();
        $this->dispatch('update-segments', $this->options);
    }

    private function getSegmentsOptions(): array|Collection
    {
        return empty($this->industry_id)
            ? []
            : Segment::query()->industry($this->industry_id)->orderBy('name')->get();
    }
    public function render()
    {
        return view('livewire.segment-dropdown', [
            'selected' => is_null(old('segments')) ? [] : explode(',', old('segments')),
        ]);
    }
}
