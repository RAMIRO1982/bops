<?php

namespace App\Livewire;

use App\Livewire\Forms\SellerSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Livewire\Attributes\On;
use Livewire\Component;

class SellerSuggestion extends Component
{
    public $supplierRequest;

    public $companies = [];

    public $showModal = false;

    public $suggestionSent = false;

    public $showConfirmationModal = false;

    public $confirmedCompany = null;

    public SellerSuggestionForm $form;

    public function mount(): void
    {
        $this->form->setSupplierRequest($this->supplierRequest);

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
        $this->form->reset(['company_id', 'phone', 'email', 'website', 'description']);
    }

    public function save(): void
    {
        $this->form->save();
        $this->suggestionSent = true;
    }

    public function render()
    {
        return view('livewire.seller-suggestion');
    }
}
