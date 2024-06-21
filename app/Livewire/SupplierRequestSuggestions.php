<?php

namespace App\Livewire;

use App\Models\RequestSuggestion;
use Illuminate\Routing\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SupplierRequestSuggestions extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $supplierRequest;
    public $showModal = false;
    public $suggestionCount = 0;

    public function mount($supplierRequest): void
    {
        $this->suggestionCount = $supplierRequest->suggestions_count;

        if(!is_null(request('request_suggestion_id'))) {
            $this->showModal = true;
        }
    }
    public function render()
    {
        $suggestions = [];
        $this->supplierRequest->load('coverages.coverageable');

        if($this->showModal) {
            $suggestions = RequestSuggestion::with(
                ['user' => ['company', 'department', 'position', 'need'], 'company'])
                ->where('supplier_request_id', $this->supplierRequest->id)
                ->when(request('request_suggestion_id'), function($query) {
                    return $query->orderByRaw("id = ".request('request_suggestion_id')." DESC");
                })
                ->simplePaginate(1, pageName: 'suggestion-page');
        }

        return view('livewire.supplier-request-suggestions', [
            'suggestions' => $suggestions,
        ]);
    }

    public function openModal(): void
    {
        $this->showModal = true;
    }

    public function hideModal($refresh = false): void
    {
        $this->showModal = false;
        if($refresh) {
            $this->redirect(route('supplier-requests.index'));
        }
    }

    public function askForHelp(): void
    {
        $this->supplierRequest->update(['sos' => 1]);
    }

    public function contactSupplier(RequestSuggestion $requestSuggestion): void
    {
        $requestSuggestion->update(['contact_supplier' => 1]);
        $this->dispatch('notify', content: __('Your message was sent successfully!'), type: 'success');
    }
}
