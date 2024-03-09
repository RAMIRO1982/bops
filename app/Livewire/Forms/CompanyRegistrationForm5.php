<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm5 extends Form
{
    public Company $company;

    #[Validate(['required'])]
    public $business_challenges;

    #[Validate(['required'])]
    public $logo;

    public $purchasing_challenges;
    public $sales_challenges;

    public function boot(): void
    {
        $this->withValidator(function ($validator) {
            $validator->after(function ($validator) {
                if (auth()->user()->need->type === 'seller') {
                    if (empty($this->sales_challenges)) {
                        $validator->errors()->add('sales_challenges', 'The field is required.');
                    }
                }
                if (auth()->user()->need->type === 'buyer') {
                    if (empty($this->purchasing_challenges)) {
                        $validator->errors()->add('purchasing_challenges', 'The field is required.');
                    }
                }
            });
        });
    }

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->business_challenges = $company->businessChallenges->toArray();
        $this->purchasing_challenges = $company->purchasingChallenges->toArray();
        $this->sales_challenges = $company->salesChallenges->toArray();
        $this->logo = $company->logo;
    }

    #[On('save-company-registration-form-5')]
    public function saveCompany(): void
    {
        $this->company->update([
            'logo' => $this->logo,
        ]);

        foreach ($this->business_challenges as $challenge) {
            $this->company->challenges()->attach($challenge);
        }

        foreach ($this->purchasing_challenges as $challenge) {
            $this->company->challenges()->attach($challenge);
        }

        foreach ($this->sales_challenges as $challenge) {
            $this->company->challenges()->attach($challenge);
        }
    }

    public function addBusinessChallenge($id): void
    {
        $this->company->challenges()->attach($id);
        $this->business_challenges = $this->company->businessChallenges()->pluck('id')->toArray();
    }

    public function removeBusinessChallenges(): void
    {
        $this->business_challenges = [];
        $this->company->businessChallenges()->detach();
    }

    public function addPurchasingChallenge($id): void
    {
        $this->company->challenges()->attach($id);
        $this->purchasing_challenges = $this->company->purchasingChallenges()->pluck('id')->toArray();
    }

    public function removePurchasingChallenges(): void
    {
        $this->purchasing_challenges = [];
        $this->company->purchasingChallenges()->detach();
    }

    public function addSalesChallenge($id): void
    {
        $this->company->challenges()->attach($id);
        $this->sales_challenges = $this->company->salesChallenges()->pluck('id')->toArray();
    }

    public function removeSalesChallenges(): void
    {
        $this->sales_challenges = [];
        $this->company->salesChallenges()->detach();
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }
}
