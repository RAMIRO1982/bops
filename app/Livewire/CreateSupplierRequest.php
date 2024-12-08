<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierRequestForm;
use App\Models\Activity;
use App\Models\SupplierRequest;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CreateSupplierRequest extends Component
{
    public $showModal = false;

    public $arrayCoverages = [];

    public $segments = [];

    public $activities = [];

    public $successMessage = false;

    public $refreshPageOnClose = false;

    public SupplierRequestForm $form;

    #[Rule('required', 'date_format:d/m/Y H:i')]
    public $closedAt;

    public function mount($coverages ): void
    {
        $this->authorize('create', SupplierRequest::class);

        $this->arrayCoverages = $coverages
            ->filter(fn ($coverage) => isset($coverage->coverageable))
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => $coverage->getCustomName(),
                ];
            });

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
        $this->closedAt = $this->form->supplierRequest->closed_at->format('d/m/Y H:i');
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

    #[On('update-closed-at')]
    public function updateCloseAt($closedAt): void
    {
        $this->closedAt = $closedAt;
        $this->validate();
        $this->form->supplierRequest->update(['closed_at' => Carbon::createFromFormat('d/m/Y H:i', $closedAt)]);
    }

    public function render()
    {
        return view('livewire.supplier_request.create');
    }
}
