<?php

namespace App\Livewire;

use App\Livewire\Forms\RateCompanyForm;
use Livewire\Attributes\On;
use Livewire\Component;

class RateCompany extends Component
{
    public RateCompanyForm $form;
    public $showModal = false;
    public $product_service_rating = 0;

    #[On('rate-company')]
    public function rateCompany($companyId): void
    {
        $this->form->company = \App\Models\Company::find($companyId);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->form->reset();
        $this->showModal = false;
    }

    public function save(): void
    {
        $this->form->save();
        $this->dispatch('notify',content:  __('Company rated successfully'), type: 'success');
        $this->dispatch('refresh-rating', $this->form->company->id);
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.rate-company');
    }
}
