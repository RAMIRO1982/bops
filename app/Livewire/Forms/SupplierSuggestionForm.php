<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Livewire\Attributes\Rule;
use Livewire\Form;

class SupplierSuggestionForm extends Form
{
    public $supplierRequest;

    #[Rule('required')]
    public $company_name = '';

    #[Rule('required')]
    public $phone = '';

    #[Rule(['required', 'email'])]
    public $email = '';

    public $company_id = null;

    public $known = null;

    public $website = '';

    public $description = '';

    public function setSupplierRequest(SupplierRequest $supplierRequest): void
    {
        $this->supplierRequest = $supplierRequest;
        $this->company_name = auth()->user()->company->name;
        $this->company_id = auth()->user()->company->id;
        $this->email = auth()->user()->sales_email;
        $this->phone = auth()->user()->whatsapp;
        $this->website = auth()->user()->company->website;
    }

    public function save(): void
    {
        $this->validate();

        if (! isset($this->company_id)) {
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
            'name' => $this->company_name,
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
