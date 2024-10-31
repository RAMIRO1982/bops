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
    public $company_name = '';

    public $company_id = null;

    #[Rule(['nullable', 'email'])]
    public $email = '';

    public $phone = '';

    public $known = null;

    public $website = '';

    #[Rule('max:1000')]
    public $description = '';

    public function save(): void
    {
        $this->validate();

        if (! isset($this->company_id)) {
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
