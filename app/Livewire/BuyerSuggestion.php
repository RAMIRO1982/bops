<?php

namespace App\Livewire;

use App\Livewire\Forms\BuyerSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class BuyerSuggestion extends Component
{
    public $showConfirmationModal = false;
    public $confirmedCompany = null;
    public $companies = [];
    public BuyerSuggestionForm $form;
    public $supplierRequest;
    public $suggestionSent = false;

    public function mount(): void
    {
        $this->companies = Company::select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    #[On('open-company-confirmation-modal')]
    public function openCompanyConfirmationModal($id): void
    {
        $this->form->company_id = $id;
        if(is_numeric($id) && Company::exists($id)) {
            $this->confirmedCompany = Company::find($id);
            $this->form->website = $this->confirmedCompany->website;

            if (isset($this->confirmedCompany->description) && !empty($this->confirmedCompany->description)) {
                $this->showConfirmationModal = true;
            }
        }
    }

    #[On('remove-confirm-company')]
    public function removeConfirmCompany(): void
    {
        $this->confirmedCompany = null;
        $this->form->reset(['company_id', 'website']);
    }

    public function save(): void
    {
        $this->form->supplierRequestId = $this->supplierRequest->id;
        $this->form->save();
        $this->suggestionSent = true;

        $this->rateSuggestedCompany();
    }

    public function render()
    {
        return view('livewire.buyer-suggestion');
    }

    private function rateSuggestedCompany(): void
    {
        if ($this->form->known == 'supplier' && ! auth()->user()->leftReview($this->form->company_id)) {
            $this->dispatch('rate-suggested-company', $this->form->company_id);
        }
    }
}
