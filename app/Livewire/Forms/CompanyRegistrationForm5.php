<?php

namespace App\Livewire\Forms;

use App\Models\Certification;
use App\Models\Company;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm5 extends Form
{
    public Company $company;

    public $sellerPaymentTerms = [];

    public $buyerPaymentTerms = [];

    public $public;

    #[Validate(new RequiredForSellerRule)]
    public $certifications = [];

    #[Validate(['integer'])]
    public $sales;

    #[Validate(['integer'])]
    public $employees;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->certifications = $company->certifications->pluck('id')->toArray();
        $this->sellerPaymentTerms = $company->sellerPaymentTerms->pluck('id')->toArray();
        $this->buyerPaymentTerms = $company->buyerPaymentTerms->pluck('id')->toArray();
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
            if (! $this->company->certifications()->where('certification_id', $certificationId)->exists()) {
                $this->company->certifications()->attach($certificationId);
            }
        }

        foreach ($this->sellerPaymentTerms as $paymentId) {
            if (! $this->company->sellerPaymentTerms()->where('payment_id', $paymentId)->exists()) {
                $this->company->sellerPaymentTerms()->attach($paymentId);
            }
        }

        foreach ($this->buyerPaymentTerms as $paymentId) {
            if (! $this->company->buyerPaymentTerms()->where('payment_id', $paymentId)->exists()) {
                $this->company->buyerPaymentTerms()->attach($paymentId);
            }
        }
    }

    public function addCertification($id): void
    {
        if (Certification::where('id', $id)->exists() && ! $this->company->certifications()->where('certification_id', $id)->exists()) {
            $this->company->certifications()->attach($id);
            $this->certifications = $this->company->certifications()->pluck('certifications.id')->toArray();
        }
    }

    public function removeCertifications(): void
    {
        $this->certifications = [];
        $this->company->certifications()->detach();
    }

    public function addSellerPaymentTerm($id): void
    {
        if (! $this->company->sellerPaymentTerms()->where('payment_id', $id)->exists()) {
            $this->company->sellerPaymentTerms()->attach($id);
            $this->sellerPaymentTerms = $this->company->sellerPaymentTerms()->pluck('payments.id')->toArray();
        }
    }

    public function removeSellerPaymentTerms(): void
    {
        $this->sellerPaymentTerms = [];
        $this->company->sellerPaymentTerms()->detach();
    }

    public function addBuyerPaymentTerm($id): void
    {
        if (! $this->company->buyerPaymentTerms()->where('payment_id', $id)->exists()) {
            $this->company->buyerPaymentTerms()->attach($id);
            $this->buyerPaymentTerms = $this->company->buyerPaymentTerms()->pluck('payments.id')->toArray();
        }
    }

    public function removeBuyerPaymentTerms(): void
    {
        $this->buyerPaymentTerms = [];
        $this->company->buyerPaymentTerms()->detach();
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }
}
