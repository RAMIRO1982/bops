<?php

namespace App\Livewire;

use App\Models\Segment;
use App\Models\Industry;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;

class IndustrySegmentsRegistration extends Component
{
    public $industry_id;
    public $industries;
    public $segments;
    public $segmentOptions = [];

    #[NoReturn]
    public function updateSegments(): void
    {
        $this->segments = [];
        $this->segmentOptions = Segment::query()->industry($this->industry_id)->orderBy('name')->get();
        $this->dispatch('update-segments', $this->segmentOptions);
    }

    #[NoReturn] #[On('remove-company-segments')]
    public function removeCompanySegments(): void
    {
        $this->segments = [];
    }

    #[On('industry-id-updated')]
    public function getSegments($industryId): void
    {
        $segments = Segment::selectRaw("id as value, name as label")->where('industry_id', $industryId)->get();
        $this->dispatch('new-segments', $segments);
    }

    #[On('add-company-segments')]
    public function add($id): void
    {
        if (!in_array($id, $this->segments)) {
            $this->segments[] = $id;
        }

    }

    public function render()
    {
        $this->industries = Industry::orderBy('name')->get();

        return view('livewire.industry-segments-registration');
    }
}
