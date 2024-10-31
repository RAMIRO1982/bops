<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Livewire\Attributes\On;
use Livewire\Component;

class SellerHomeSuggestion extends Component
{
    public $supplierRequest;

    public $companies = [];

    public $showModal = false;

    public $sentApplication = false;

    public $showConfirmationModal = false;

    public $confirmedCompany = null;

    public SupplierSuggestionForm $form;

    public function mount(): void
    {
        $this->companies = Company::select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    #[On('open-supplier-suggestion-modal')]
    public function openModal($id): void
    {
        $this->form->reset();
        $this->supplierRequest = SupplierRequest::find($id);
        $this->form->setSupplierRequest($this->supplierRequest);
        $this->dispatch('select-company', auth()->user()->company_id);
        $this->sentApplication = false;
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    #[On('open-company-confirmation-modal')]
    public function openCompanyConfirmationModal($id): void
    {
        $this->setConfirmedCompany($id);

        if (isset($this->confirmedCompany)) {
            if (isset($this->confirmedCompany->description)) {
                $this->showConfirmationModal = true;
            } else {
                $this->confirmCompany();
            }
        } else {
            $this->form->company_id = null;
            $this->form->company_name = $id;
        }
    }

    public function confirmCompany(): void
    {
        $this->showConfirmationModal = false;
        $this->form->company_id = $this->confirmedCompany->id;
        $this->form->company_name = $this->confirmedCompany->name;
        $this->form->website = $this->confirmedCompany->website;
        $this->dispatch('select-company', $this->confirmedCompany->id);
    }

    #[On('remove-confirm-company')]
    public function removeConfirmCompany(): void
    {
        $this->confirmedCompany = null;
        $this->form->reset(['company_id', 'company_name', 'phone', 'email', 'website', 'description']);
    }

    public function save(): void
    {
        $this->form->save();
        $this->dispatch('update-supplier-request-table')->component(SellerHomeTable::class);

        if (empty($this->supplierRequest->purchase_email)) {
            $this->showModal = false;
            $this->dispatch('notify', content: __('Your application was sent successfully.'), type: 'success');
        } else {
            $this->sentApplication = true;
        }
    }

    public function render()
    {
        return view('livewire.seller-home-suggestion');
    }

    private function setConfirmedCompany($id): void
    {
        $this->confirmedCompany = Company::find($id);
        if (! isset($this->confirmedCompany)) {
            $this->confirmedCompany = Company::where('name', $id)->first();
        }
    }
}
