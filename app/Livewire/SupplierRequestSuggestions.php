<?php

namespace App\Livewire;

use App\Models\RequestSuggestion;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierRequestSuggestions extends Component
{
    use WithPagination;

    public $supplierRequest;
    public $showModal = false;

    public function mount($supplierRequest)
    {
        if(!is_null(request('request_suggestion_id'))) {
            $this->showModal = true;
        }
    }
    public function render()
    {
        $suggestions = RequestSuggestion::where('supplier_request_id', $this->supplierRequest->id)
            ->when(request('request_suggestion_id'), function($query) {
                return $query->orderByRaw("id = ".request('request_suggestion_id')." DESC");
            })
            ->simplePaginate(1, pageName: 'suggestion-page');

        return view('livewire.supplier-request-suggestions', [
            'suggestions' => $suggestions,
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
