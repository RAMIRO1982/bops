<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm5 extends Form
{
    public Company $company;

    public $payments;
    public $public;

    #[Validate(new RequiredForSellerRule())]
    public $certifications = [];

    #[Validate(['integer'])]
    public $sales;

    #[Validate(['integer'])]
    public $employees;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->certifications = $company->certifications->pluck('id')->toArray();
        $this->payments = $company->payments->pluck('id')->toArray();
        $this->sales = $company->sales;
        $this->employees = $company->employees;
        $this->public = $company->public;
    }

    #[On('save-company-registration-form-5')]
    public function saveCompany(): void
    {
        $this->company->update([
            'sales' => $this->sales,
            'employees' => $this->employees,
            'public' => $this->public,
        ]);

        foreach ($this->certifications as $certificationId) {
            if (!$this->company->certifications()->where('certification_id', $certificationId)->exists()) {
                $this->company->certifications()->attach($certificationId);
            }
        }

        foreach ($this->payments as $paymentId) {
            if (!$this->company->payments()->where('payment_id', $paymentId)->exists()) {
                $this->company->payments()->attach($paymentId);
            }
        }
    }

    public function addCertification($id): void
    {
        if (!$this->company->certifications()->where('certification_id', $id)->exists()) {
            $this->company->certifications()->attach($id);
            $this->certifications = $this->company->certifications()->pluck('certifications.id')->toArray();
        }
    }

    public function removeCertifications(): void
    {
        $this->certifications = [];
        $this->company->certifications()->detach();
    }

    public function addPayment($id): void
    {
        if (!$this->company->payments()->where('payment_id', $id)->exists()) {
            $this->company->payments()->attach($id);
            $this->payments = $this->company->payments()->pluck('payments.id')->toArray();
        }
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
