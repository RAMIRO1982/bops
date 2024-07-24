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
    public $showConfirm = false;
    public $confirmCompany = null;
    public $companySearch = '';
    public $foundCompanies = [];
    public BuyerSuggestionForm $form;
    public $supplierRequest;

    public function save(): void
    {
        $this->form->save();
        $this->showModal = false;

        if($this->form->known == 'supplier' && !auth()->user()->leftReview($this->form->company_id)) {
            $this->dispatch('rate-suggested-company', $this->form->company_id);
        } else {
            $this->dispatch('notify', content: __('Your suggestion has been sent successfully.'), type: 'success');
        }
    }

    #[On('open-supplier-suggestion-modal')]
    public function openModal($id): void
    {
        $this->form->reset(['company', 'company_id', 'phone', 'email', 'website', 'known', 'description']);
        $this->supplierRequest = SupplierRequest::find($id);
        $this->form->supplierRequestId = $id;
        $this->showModal = true;
        $this->dispatch('hide-loading');
    }

    public function openConfirmCompany($id): void
    {
        $this->confirmCompany = Company::find($id);
        $this->showConfirm = true;
    }

    public function hideConfirm(): void
    {
        $this->hideFoundCompanies();
        $this->showConfirm = false;
    }

    public function confirm(): void
    {
        $this->hideConfirm();
        $this->form->company = $this->confirmCompany->name;
        $this->form->company_id = $this->confirmCompany->id;
    }

    public function search(): void
    {
        $this->form->company_id = null;

        if ($this->form->company == '') {
            $this->hideFoundCompanies();
            return;
        }

        $this->foundCompanies = Company::where('confirmed', 1)
            ->where('name', 'like', "%{$this->form->company}%")
            ->orderBy('name')
            ->limit(50)
            ->get();
    }

    public function hideFoundCompanies(): void
    {
        $this->foundCompanies = [];
    }

    public function render()
    {
        return view('livewire.buyer-community-suggestion');
    }
}
