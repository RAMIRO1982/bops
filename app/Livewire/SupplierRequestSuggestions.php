<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class SupplierRequestSuggestions extends Component
{
    use WithPagination;

    public $supplierRequest;
    public $showModal = false;

    public function render()
    {
        return view('livewire.supplier-request-suggestions', [
            'suggestions' => $this->supplierRequest->suggestions()->simplePaginate(1, pageName: 'suggestion-page'),
        ]);
    }

    public function openModal(): void
    {
        $this->showModal = true;
    }

    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function askForHelp(): void
    {
        $this->supplierRequest->update(['sos' => 1]);
    }
}
