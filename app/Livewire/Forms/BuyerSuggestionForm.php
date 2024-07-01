<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Livewire\Attributes\Rule;
use Livewire\Form;

class BuyerSuggestionForm extends Form
{
    public $supplierRequest;

    #[Rule('required')]
    public $company = '';

    #[Rule(['nullable', 'email'])]
    public $email;

    public $company_id = null;
    public $phone;
    public $known;
    public $website;
    public $description;

    public function setSupplierRequest(SupplierRequest $supplierRequest): void
    {
        $this->supplierRequest = $supplierRequest;
    }

    public function save(): void
    {
        $this->validate();

        if(!isset($this->company_id)) {
            $company = Company::create([
                'name' => $this->company,
                'website' => $this->website,
                'suggested' => true,
            ]);

            $this->company_id = $company->id;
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

        $this->clean();
    }

    public function clean(): void
    {
        $this->company = '';
        $this->company_id = null;
        $this->phone = '';
        $this->email = '';
        $this->website = '';
        $this->known = '';
        $this->description = '';
    }
}
