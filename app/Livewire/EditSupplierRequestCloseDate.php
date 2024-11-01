<?php

namespace App\Livewire;

use App\Models\SupplierRequest;
use Carbon\Carbon;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;

class EditSupplierRequestCloseDate extends Component
{
    public $showModal = false;

    public $supplierRequest;

    #[Rule(['required', 'date_format:d/m/Y H:i'])]
    public $closedAt;

    #[On('show-supplier-request-close-at-modal')]
    public function showModal($id): void
    {
        $this->supplierRequest = SupplierRequest::find($id);
        $this->closedAt = $this->supplierRequest->closed_at->format('d/m/Y H:i');
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    #[On('set-closed-at')]
    public function setCloseAt($closedAt): void
    {
        $this->closedAt = $closedAt;
    }

    public function save(): void
    {
        $this->validate();
        $this->supplierRequest->update(['closed_at' => Carbon::createFromFormat('d/m/Y H:i', $this->closedAt)]);
        $this->showModal = false;

        Flux::toast(
            variant: 'success',
            heading: __('Supplier request updated'),
            text: __('Your supplier request has been updated successfully!')
        );

        $this->dispatch('update-supplier-request-table')->to(SupplierRequestTable::class);
    }

    public function render()
    {
        return view('livewire.edit-supplier-request-close-date');
    }
}
