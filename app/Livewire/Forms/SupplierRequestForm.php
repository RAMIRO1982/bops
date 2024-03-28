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

    #[Rule(['required', 'array'])]
    #[Rule('max:3', as: ' ')]
    public $segments = [];
    public $activities = [];
    public $request_type;

    #[Rule('required')]
    public $description;

    public $network_buyers = true;
    public $related_suppliers = false;

    public function boot(): void
    {
        $this->withValidator(function ($validator) {
            $validator->after(function ($validator) {
                if (!$this->network_buyers && !$this->related_suppliers) {
                    $validator->errors()->add('network_buyers', 'Choose at least one option.');
                    $validator->errors()->add('related_suppliers', 'Choose at least one option.');
                }
            });
        });
    }

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->purchase_email = $company->purchase_email1;
    }

    public function save(): void
    {
        $this->validate();

        $supplierRequest = SupplierRequest::create([
            'user_id' => \Auth::id(),
            'required_product' => $this->required_product,
            'purchase_email' => $this->purchase_email,
            'request_type' => $this->request_type,
            'description' => $this->description,
            'network_buyers' => $this->network_buyers,
            'related_suppliers' => $this->related_suppliers,
        ]);

        foreach ($this->coverages as $coverageId) {
            $supplierRequest->coverages()->attach($coverageId);
        }

        foreach ($this->activities as $activityId) {
            $supplierRequest->activities()->attach($activityId);
        }

        foreach ($this->segments as $segmentId) {
            $supplierRequest->segments()->attach($segmentId);
        }

        $this->required_product = '';
        $this->request_type = '';
        $this->description = '';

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

    public function addSegment($id): void
    {
        $this->segments[] = $id;
    }

    public function removeSegments(): void
    {
        $this->segments = [];
    }
}
