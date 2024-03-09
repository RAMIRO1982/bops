<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm4;
use Livewire\Component;

class CompanyRegistration4 extends Component
{
    public CompanyRegistrationform4 $form4;
    public $showModal = false;
    public $company;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(4);
        $this->form4->setCompany($this->company);
    }

    public function storeField(): void
    {
        $this->form4->saveCompany();
    }

    public function save(): void
    {
        $this->form4->saveForm();
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-4');
    }
}
