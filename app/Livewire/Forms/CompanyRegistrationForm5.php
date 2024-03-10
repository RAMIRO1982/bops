<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForBuyerRule;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm5 extends Form
{
    public Company $company;

    #[Validate(['required'])]
    public $business_challenges;

    #[Validate(new RequiredForBuyerRule())]
    public $purchasing_challenges;

    #[Validate(new RequiredForSellerRule())]
    public $sales_challenges;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->business_challenges = $company->businessChallenges->pluck('id')->toArray();
        $this->purchasing_challenges = $company->purchasingChallenges->pluck('id')->toArray();
        $this->sales_challenges = $company->salesChallenges->pluck('id')->toArray();
    }

    #[On('save-company-registration-form-5')]
    public function saveCompany(): void
    {
        foreach ($this->business_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }

        foreach ($this->purchasing_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }

        foreach ($this->sales_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }
    }

    public function addBusinessChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->business_challenges = $this->company->businessChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removeBusinessChallenges(): void
    {
        $this->business_challenges = [];
        $challenges = $this->company->businessChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function addPurchasingChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->purchasing_challenges = $this->company->purchasingChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removePurchasingChallenges(): void
    {
        $this->purchasing_challenges = [];
        $challenges = $this->company->purchasingChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function addSalesChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->sales_challenges = $this->company->salesChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removeSalesChallenges(): void
    {
        $this->sales_challenges = [];
        $challenges = $this->company->salesChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }
}
