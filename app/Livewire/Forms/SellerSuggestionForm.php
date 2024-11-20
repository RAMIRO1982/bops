<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Livewire\Attributes\Rule;
use Livewire\Form;

class SellerSuggestionForm extends Form
{
    public $supplierRequest;

    #[Rule('required')]
    public $company_id = null;

    #[Rule('required')]
    public $phone = null;

    #[Rule(['required', 'email'])]
    public $email = null;

    public $known = null;

    public $website = null;

    #[Rule('max:1000')]
    public $description = null;

    public function setSupplierRequest(SupplierRequest $supplierRequest): void
    {
        $this->supplierRequest = $supplierRequest;
        $this->company_id = auth()->user()->company_id;
        $this->email = auth()->user()->sales_email;
        $this->phone = auth()->user()->whatsapp;
        $this->website = auth()->user()->company->website;
    }

    public function save(): void
    {
        $this->validate();

        if (! is_numeric($this->company_id) || Company::find($this->company_id) === null) {
            $this->company_id = $this->createCompany();
        } else {
            $this->updateCompanyWebsite();
        }

        RequestSuggestion::create([
            'supplier_request_id' => $this->supplierRequest->id,
            'user_id' => \Auth::id(),
            'company_id' => $this->company_id,
            'phone' => $this->phone,
            'email' => $this->email,
            'known' => $this->known,
            'website' => $this->website,
            'description' => $this->description,
        ]);
    }

    private function createCompany(): int
    {
        $company = Company::create([
            'name' => $this->company_id,
            'website' => $this->website,
            'suggested' => true,
        ]);

        return $company->id;
    }

    private function updateCompanyWebsite(): void
    {
        $company = Company::find($this->company_id);
        if ($company->website === null) {
            $company->update(['website' => $this->website]);
        }
    }
}
