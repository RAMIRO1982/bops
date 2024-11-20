<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\RequestSuggestion;
use Livewire\Attributes\Rule;
use Livewire\Form;

class BuyerSuggestionForm extends Form
{
    public $supplierRequestId;

    #[Rule('required')]
    public $company_id = null;

    #[Rule(['nullable', 'email'])]
    public $email = null;

    public $phone = null;

    public $known = null;

    public $website = null;

    #[Rule('max:1000')]
    public $description = null;

    public function save(): void
    {
        $this->validate();

        if (! is_numeric($this->company_id) || Company::find($this->company_id) === null) {
            $this->company_id = $this->createCompany();
        } else {
            $this->updateCompanyWebsite();
        }

        RequestSuggestion::create([
            'supplier_request_id' => $this->supplierRequestId,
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
