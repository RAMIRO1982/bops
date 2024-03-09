<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm5;
use App\Models\Challenge;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration5 extends Component
{
    public CompanyRegistrationform5 $form5;
    public $showModal = false;
    public $company;
    public $businessChallenges;
    public $purchasingChallenges;
    public $salesChallenges;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(5);
        $this->form5->setCompany($this->company);
        $this->businessChallenges = Challenge::where('type', 'business')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });
        $this->purchasingChallenges = Challenge::where('type', 'purchasing')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });
        $this->salesChallenges = Challenge::where('type', 'sales')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });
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

    #[On('add-business_challenges')]
    public function addBusinessChallenges($id): void
    {
        $this->form5->addBusinessChallenge($id);
    }

    #[On('remove-business_challenges')]
    public function removeBusinessChallenges(): void
    {
        $this->form5->removeBusinessChallenges();
    }

    #[On('add-purchasing_challenges')]
    public function addPurchasingChallenges($id): void
    {
        $this->form5->addPurchasingChallenge($id);
    }

    #[On('remove-purchasing_challenges')]
    public function removePurchasingChallenges(): void
    {
        $this->form5->removePurchasingChallenges();
    }

    #[On('add-sales_challenges')]
    public function addSalesChallenges($id): void
    {
        $this->form5->addSalesChallenge($id);
    }

    #[On('remove-sales_challenges')]
    public function removeSalesChallenges(): void
    {
        $this->form5->removeSalesChallenges();
    }

    public function render()
    {
        return view('livewire.company-registration-5');
    }
}
