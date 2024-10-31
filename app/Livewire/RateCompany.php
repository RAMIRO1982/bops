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

    public $suggestedCompany = false;

    public $elementsToRate = [
        'product_service_rating' => 'Product/service compliance with requirements',
        'punctuality' => 'On-time delivery',
        'communication' => 'Clear communication',
        'value_for_money' => 'Value for money',
        'customer_support' => 'Customer support',
    ];

    #[On('rate-company')]
    public function rateCompany($companyId): void
    {
        $this->suggestedCompany = false;
        $this->form->reset();
        $this->form->company = Company::find($companyId);
        $this->showModal = true;
    }

    #[On('rate-suggested-company')]
    public function rateSuggestedCompany($companyId): void
    {
        $this->suggestedCompany = true;
        $this->form->reset();
        $this->form->company = Company::find($companyId);
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->form->save();
        $this->dispatch('notify', content: __('Company rated successfully'), type: 'success');
        $this->dispatch('refresh-rating', $this->form->company->id);
        $this->suggestedCompany = false;
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.rate-company');
    }
}
