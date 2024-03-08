<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForBuyerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Rules\RequiredForSellerRule;

class CompanyRegistrationForm3 extends Form
{
    public Company $company;

    #[Validate('required')]
    public $locations;
    public $address;

    #[Validate(new RequiredForSellerRule())]
    public $coverages;

    #[Validate(new RequiredForSellerRule())]
    public $sales_email1;
    public $sales_email2;

    #[Validate(new RequiredForBuyerRule())]
    public $purchase_email1;
    public $purchase_email2;

    #[Validate(new RequiredForSellerRule())]
    public $whatsapp1;
    public $whatsapp2;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->locations = $company->locations->pluck('id')->toArray();
        $this->address = $company->address;
        $this->locations = $company->coverages->pluck('id')->toArray();
        $this->sales_email1 = $company->sales_email1;
        $this->sales_email2 = $company->sales_email2;
        $this->purchase_email1 = $company->purchase_email1;
        $this->purchase_email2 = $company->purchase_email2;
        $this->whatsapp1 = $company->whatsapp1;
        $this->whatsapp2 = $company->whatsapp2;
    }

    #[On('save-company-registration-form-3')]
    public function saveCompany(): void
    {
        $this->company->update([
            'address' => $this->address,
            'sales_email1' => $this->sales_email1,
            'sales_email2' => $this->sales_email2,
            'purchase_email1' => $this->purchase_email1,
            'purchase_email2' => $this->purchase_email2,
            'whatsapp1' => $this->whatsapp1,
            'whatsapp2' => $this->whatsapp2,
        ]);

        foreach ($this->locations as $location) {
            $this->company->locations()->attach($location);
        }

        foreach ($this->coverages as $coverage) {
            $this->company->coverages()->attach($coverage);
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
    }

    public function addLocation($id): void
    {
        $this->company->locations()->attach($id);
        $this->locations = $this->company->locations->pluck('id')->toArray();
    }

    public function removeLocations(): void
    {
        $this->locations = [];
        $this->company->locations()->detach();
    }

    public function addCoverage($id): void
    {
        $this->company->coverages()->attach($id);
        $this->locations = $this->company->coverages->pluck('id')->toArray();
    }

    public function removeCoverages(): void
    {
        $this->coverages = [];
        $this->company->coverages()->detach();
    }

}
