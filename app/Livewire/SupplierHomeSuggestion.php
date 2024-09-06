<?php

namespace App\Livewire;

use App\Livewire\Forms\SupplierSuggestionForm;
use App\Models\Company;
use App\Models\SupplierRequest;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierHomeSuggestion extends Component
{
    public $supplierRequest;
    public $showModal = false;
    public $sentApplication = false;
    public $showConfirm = false;
    public $confirmCompany = null;
    public $companySearch = '';
    public $foundCompanies = [];

    public SupplierSuggestionForm $form;

    public function save(): void
    {
        $this->form->save();

        if(empty($this->supplierRequest->purchase_email)) {
            $this->showModal = false;
            $this->dispatch('notify', content: __('Your application was sent successfully.'), type: 'success');
        } else {
            $this->sentApplication = true;
        }
    }

    #[On('show-supplier-home-suggestion-modal')]
    public function openModal($id): void
    {
        $this->supplierRequest = SupplierRequest::with('coverages.coverageable')->find($id);
        $this->form->setSupplierRequest($this->supplierRequest);
        $this->sentApplication = false;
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
        return view('livewire.supplier-home-suggestion');
    }
}
