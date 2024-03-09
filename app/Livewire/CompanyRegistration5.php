<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm5;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration5 extends Component
{
    public CompanyRegistrationform5 $form5;
    public $showModal = false;
    public $company;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(5);
        $this->form5->setCompany($this->company);
    }

    public function storeField(): void
    {
        $this->form5->saveCompany();
    }

    public function save(): void
    {
        $this->form5->saveForm();
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    #[On('add-business-challenges')]
    public function addBusinessChallenges($id): void
    {
        $this->form5->addBusinessChallenge($id);
    }

    #[On('remove-business-challenges')]
    public function removeBusinessChallenges(): void
    {
        $this->form5->removeBusinessChallenges();
    }

    #[On('add-purchasing-challenges')]
    public function addPurchasingChallenges($id): void
    {
        $this->form5->addPurchasingChallenge($id);
    }

    #[On('remove-purchasing-challenges')]
    public function removePurchasingChallenges(): void
    {
        $this->form5->removePurchasingChallenges();
    }

    #[On('add-sales-challenges')]
    public function addSalesChallenges($id): void
    {
        $this->form5->addSalesChallenge($id);
    }

    #[On('remove-sales-challenges')]
    public function removeSalesChallenges(): void
    {
        $this->form5->removeSalesChallenges();
    }
    
    public function render()
    {
        return view('livewire.company-registration-5');
    }
}
