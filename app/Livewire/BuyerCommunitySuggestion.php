<?php

namespace App\Livewire;

use App\Livewire\Forms\BuyerSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Livewire\Attributes\On;
use Livewire\Component;

class BuyerCommunitySuggestion extends Component
{
    public $showModal = false;
    public $showConfirmationModal = false;
    public $confirmedCompany = null;
    public $companySearch = '';
    public $companies = [];
    public BuyerSuggestionForm $form;
    public $supplierRequest;

    public function mount(): void
    {
        $this->companies = Company::select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    #[On('open-supplier-suggestion-modal')]
    public function openModal($id): void
    {
        $this->dispatch('clear_company_dropdown');
        $this->form->reset(['company_name', 'company_id', 'phone', 'email', 'website', 'known', 'description']);
        $this->supplierRequest = SupplierRequest::find($id);
        $this->form->supplierRequestId = $id;
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    #[On('open-company-confirmation-modal')]
    public function openCompanyConfirmationModal($id): void
    {
        $this->confirmedCompany = $this->getConfirmedCompany($id);

        if(isset($this->confirmedCompany)) {
            if(isset($this->confirmedCompany->description)) {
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
    }

    #[On('remove-confirm-company')]
    public function removeConfirmCompany(): void
    {
        $this->form->company_id = null;
        $this->form->company_name = '';
    }

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;
        $this->rateSuggestedCompany();
    }

    public function render()
    {
        return view('livewire.buyer-community-suggestion');
    }

    private function rateSuggestedCompany(): void
    {
        if ($this->form->known == 'supplier' && !auth()->user()->leftReview($this->form->company_id)) {
            $this->dispatch('rate-suggested-company', $this->form->company_id);
        } else {
            $this->dispatch('notify', content: __('Your suggestion has been sent successfully.'), type: 'success');
        }
    }

    private function getConfirmedCompany($id): null|Company
    {
        $company = Company::find($id);
        if (isset($company)) {
            return $company;
        }

        return Company::where('name', $id)->first();
    }
}
