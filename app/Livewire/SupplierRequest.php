<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierRequestForm;
use App\Models\Activity;
use App\Models\City;
use App\Models\Coverage;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierRequest extends Component
{
    public $showModal = false;
    public $coverages;
    public $segments;
    public $activities;
    public $successMessage;


    public SupplierRequestForm $form;

    public function mount(): void
    {
        $this->form->setCompany(auth()->user()->company);
        $this->coverages = Coverage::with('coverageable')
            ->has('coverageable')
            ->get()
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => ($coverage->coverageable_type == City::class) ? $coverage->coverageable->getNameWithCountry() : $coverage->coverageable->name,
                ];
            });

        $this->segments = Segment::all();

        $this->activities = Activity::orderBy('description')->get()->map(function ($activity) {
            return [
                'id' => $activity->id,
                'name' => $activity->description,
            ];
        });
    }

    #[On('add-coverages')]
    public function addCoverages($id): void
    {
        $this->form->addCoverage($id);
    }

    #[On('remove-coverages')]
    public function removeCoverages(): void
    {
        $this->form->removeCoverages();
    }

    #[On('add-activities')]
    public function addActivities($id): void
    {
        $this->form->addActivity($id);
    }

    #[On('remove-activities')]
    public function removeActivities(): void
    {
        $this->form->removeActivities();
    }

    #[On('add-segments')]
    public function addSegments($id): void
    {
        $this->form->addSegment($id);
    }

    #[On('remove-segments')]
    public function removeSegments(): void
    {
        $this->form->removeSegments();
    }

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;
        $this->dispatch('notify', content: __('Your request has been sent successfully.'), type: 'success');
    }

    #[On('show-supplier-request-modal')]
    public function showModal(): void
    {
        $this->render();
        $this->showModal = true;
    }

    #[On('hide-supplier-request-modal')]
    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.supplier-request');
    }
}
