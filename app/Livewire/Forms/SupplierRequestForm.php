<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\SupplierRequest;
use App\Notifications\SentSupplierRequest;
use Livewire\Attributes\Rule;
use Livewire\Form;

class SupplierRequestForm extends Form
{
    public $company;

    #[Rule('required')]
    public $required_product;

    #[Rule('required')]
    public $coverages = [];

    #[Rule(['required', 'email'])]
    public $purchase_email;

    #[Rule('required')]
    public $segment_id;
    public $activities = [];
    public $request_type;

    #[Rule('required')]
    public $description;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->purchase_email = $company->purchase_email1;
        $this->activities = $company->activities->pluck('id')->toArray();
    }

    public function save(): void
    {
        $this->validate();

        $supplierRequest = SupplierRequest::create([
            'user_id' => \Auth::id(),
            'segment_id' => $this->segment_id,
            'required_product' => $this->required_product,
            'purchase_email' => $this->purchase_email,
            'request_type' => $this->request_type,
            'description' => $this->description,
        ]);

        foreach ($this->coverages as $coverageId) {
            $supplierRequest->coverages()->attach($coverageId);
        }

        foreach ($this->activities as $activityId) {
            $supplierRequest->activities()->attach($activityId);
        }

        $this->reset();

//        \Auth::user()->notify(new SentSupplierRequest($supplierRequest));
    }

    public function addCoverage($id): void
    {
        $this->coverages[] = $id;
    }

    public function removeCoverages(): void
    {
        $this->coverages = [];
    }

    public function addActivity($id): void
    {
        $this->activities[] = $id;
    }

    public function removeActivities(): void
    {
        $this->activities = [];
    }
}
