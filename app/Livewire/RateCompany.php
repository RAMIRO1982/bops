<?php

namespace App\Livewire;

use App\Livewire\Forms\RateCompanyForm;
use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Component;

class RateCompany extends Component
{
    public RateCompanyForm $form;
    public $showModal = false;
    public $product_service_rating = 0;
    public $suggestedCompany = false;

    #[On('rate-company')]
    public function rateCompany($companyId): void
    {
        $this->form->company = Company::find($companyId);
        $this->showModal = true;
    }

    #[On('rate-suggested-company')]
    public function rateSuggestedCompany($companyId): void
    {
        $this->form->company = Company::find($companyId);
        $this->suggestedCompany = true;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->form->save();
        $this->dispatch('notify',content:  __('Company rated successfully'), type: 'success');
        $this->dispatch('refresh-rating', $this->form->company->id);
        $this->suggestedCompany = false;
        $this->form->reset();
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.rate-company');
    }
}
