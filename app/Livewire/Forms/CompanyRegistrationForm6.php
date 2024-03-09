<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForBuyerRule;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm6 extends Form
{
    public Company $company;

    #[Validate(['required'])]
    public $certifications;
    public $sales;
    public $employees;
    public $payments;
    public $public;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->certifications = $company->certifications->pluck('id')->toArray();
        $this->payments = $company->payments->pluck('id')->toArray();
        $this->sales = $company->sales;
        $this->employees = $company->employees;
        $this->public = $company->public;
    }

    #[On('save-company-registration-form-6')]
    public function saveCompany(): void
    {
        $this->company->update([
            'sales' => $this->sales,
            'employees' => $this->employees,
            'public' => $this->public,
        ]);

        foreach ($this->certifications as $certification) {
            $this->company->certifications()->attach($certification);
        }

        foreach ($this->payments as $payment) {
            $this->company->payments()->attach($payment);
        }
    }

    public function addCertification($id): void
    {
        $this->company->certifications()->attach($id);
        $this->certifications = $this->company->certifications()->pluck('certifications.id')->toArray();
    }

    public function removeCertifications(): void
    {
        $this->certifications = [];
        $this->company->certifications()->detach();
    }

    public function addPayment($id): void
    {
        $this->company->payments()->attach($id);
        $this->payments = $this->company->payments()->pluck('payments.id')->toArray();
    }

    public function removePayments(): void
    {
        $this->payments = [];
        $this->company->payments()->detach();
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }
}
