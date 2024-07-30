<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierRequestForm;
use App\Models\Activity;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierRequest extends Component
{
    public $showModal = false;
    public $arrayCoverages;
    public $segments;
    public $activities = [];
    public $successMessage = false;
    public $refreshPageOnClose = false;
    public SupplierRequestForm $form;

    public function mount($coverages): void
    {
        $this->arrayCoverages = $coverages
            ->filter(fn ($coverage) => isset($coverage->coverageable))
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => $coverage->getCustomName(),
                ];
            });

        $this->form->setCompany(auth()->user()->company);

        $this->activities = Activity::orderBy('description')
            ->get()
            ->map(function ($activity) {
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
        $this->successMessage = true;
    }

    #[On('show-supplier-request-modal')]
    public function showModal(): void
    {
        $this->refreshPageOnClose = auth()->user()->supplierRequests()->count() === 0;
        $this->successMessage = false;
        $this->form->reset();
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    public function render()
    {
        return view('livewire.supplier-request');
    }
}
