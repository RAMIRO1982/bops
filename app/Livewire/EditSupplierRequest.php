<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierRequestForm;
use App\Models\Activity;
use App\Models\SupplierRequest;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class EditSupplierRequest extends Component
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
        $this->dispatch('update-supplier-request-table')->to(SupplierRequestTable::class);

        Flux::toast(
            variant: 'success',
            heading: __('Supplier request updated'),
            text: __('Your supplier request has been updated successfully!')
        );

        $this->showModal = false;
    }

    #[On('show-edit-supplier-request-modal')]
    public function showEditSupplierRequestModal($id): void
    {
        $this->form->setSupplierRequest($id);
        $this->authorize('update', $this->form->supplierRequest);

        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    #[On('finish-supplier-request')]
    public function finishSupplierRequest($id): void
    {
        $supplierRequest = SupplierRequest::find($id);

        $this->authorize('update', $supplierRequest);

        $supplierRequest->update([
            'state' => 'finished',
            'closed_at' => now(),
        ]);

        $this->dispatch('hide-loading');
        $this->dispatch('update-supplier-request-table')->to(SupplierRequestTable::class);

        Flux::toast(
            variant: 'success',
            heading: __('Supplier request updated'),
            text: __('Your supplier request has been updated successfully!')
        );
    }

    public function render()
    {
        return view('livewire.supplier_request.edit');
    }
}
