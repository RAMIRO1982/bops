<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Rules\RequiredForSellerRule;

class CompanyRegistrationForm3 extends Form
{
    public Company $company;

    public $locations = [];
    public $address;
    public $coverages = [];

    #[Validate('email', onUpdate: false)]
    public $sales_email1;

    #[Validate(['email'])]
    public $sales_email2;

    #[Validate('email', onUpdate: false)]
    public $purchase_email1;

    #[Validate(['email'])]
    public $purchase_email2;

    public $whatsapp1;
    public $whatsapp2;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->locations = $company->locations->pluck('id')->toArray();
        $this->address = $company->address;
        $this->coverages = $company->coverages->pluck('id')->toArray();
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

        foreach ($this->locations as $cityId) {
            if (!$this->company->locations()->where('city_id', $cityId)->exists()) {
                $this->company->locations()->attach($cityId);
            }
        }

        foreach ($this->coverages as $coverageId) {
            if (!$this->company->coverages()->where('coverage_id', $coverageId)->exists()) {
                $this->company->coverages()->attach($coverageId);
            }
        }
    }

    public function saveForm(): void
    {
        $this->validate([
            'purchase_email1' => [
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (auth()->user()->need->type === 'buyer') {
                        if (empty($this->purchase_email1)) {
                            $fail("The field is required.");
                        }
                    }
                },
            ],
            'sales_email1' => [
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (auth()->user()->need->type === 'seller') {
                        if (empty($this->sales_email1)) {
                            $fail("The field is required.");
                        }
                    }
                },
            ],
            'whatsapp1' => [
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (auth()->user()->need->type === 'seller') {
                        if (empty($this->whatsapp1)) {
                            $fail("The field is required.");
                        }
                    }
                },
            ],
            'locations' => [
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (count($this->locations) === 0) {
                        $fail("The field is required.");
                    }
                },
            ],
            'coverages' => [
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (auth()->user()->need->type === 'seller') {
                        if (count($this->coverages) === 0) {
                            $fail("The field is required.");
                        }
                    }
                },
            ],
        ]);
        $this->saveCompany();
    }

    public function addLocation($id): void
    {
        if (!$this->company->locations()->where('city_id', $id)->exists()) {
            $this->company->locations()->attach($id);
            $this->locations = $this->company->locations->pluck('id')->toArray();
        }
    }

    public function removeLocations(): void
    {
        $this->locations = [];
        $this->company->locations()->detach();
    }

    public function addCoverage($id): void
    {
        if (!$this->company->coverages()->where('coverage_id', $id)->exists()) {
            $this->company->coverages()->attach($id);
            $this->coverages = $this->company->coverages->pluck('id')->toArray();
        }
    }

    public function removeCoverages(): void
    {
        $this->coverages = [];
        $this->company->coverages()->detach();
    }

}
