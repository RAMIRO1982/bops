<?php

namespace App\Livewire\Forms;

use App\Enums\SupplierRequestType;
use App\Models\SupplierRequest;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SupplierRequestForm extends Form
{
    public $supplierRequest = null;

    public $required_product = null;

    public $coverages = [];

    public $purchase_email = null;

    public $segments = [];

    public $activities = [];

    public $request_type = null;

    public $description = null;

    public $network_buyers = true;

    public $related_suppliers = false;

    protected function rules(): array
    {
        return [
            'required_product' => 'required|max:255',
            'purchase_email' => 'nullable|email',
            'description' => 'required|max:1000',
            'network_buyers' => 'boolean',
            'related_suppliers' => 'boolean',
            'activities' => [
                Rule::exists('activities', 'id'),
                'array'
            ],
            'coverages' => [
                Rule::exists('coverages', 'id'),
                'array',
                'required'
            ],
            'segments' => [
                Rule::exists('segments', 'id'),
                'array',
                'required',
                'max:3'
            ]
        ];
    }

    public function boot(): void
    {
        $this->withValidator(function ($validator) {
            $validator->after(function ($validator) {
                if (in_array($this->network_buyers, [0, false, '']) && in_array($this->related_suppliers, [0, false, ''])) {
                    $validator->errors()->add('network_buyers', __('Choose at least one option'));
                    $validator->errors()->add('related_suppliers', __('Choose at least one option'));
                }
            });
        });
    }

    public function setSupplierRequest($id): void
    {
        $this->supplierRequest = SupplierRequest::find($id);
        $this->required_product = $this->supplierRequest->required_product;
        $this->purchase_email = $this->supplierRequest->purchase_email;
        $this->request_type = $this->supplierRequest->request_type;
        $this->description = $this->supplierRequest->description;
        $this->network_buyers = $this->supplierRequest->network_buyers;
        $this->related_suppliers = $this->supplierRequest->related_suppliers;
        $this->coverages = $this->supplierRequest->coverages->pluck('id')->toArray();
        $this->activities = $this->supplierRequest->activities->pluck('id')->toArray();
        $this->segments = $this->supplierRequest->segments->pluck('id')->toArray();
    }

    public function save(): void
    {
        $this->validate();

        $arrayValues = [
            'user_id' => auth()->id(),
            'required_product' => $this->required_product,
            'purchase_email' => $this->purchase_email,
            'request_type' => $this->request_type,
            'description' => $this->description,
            'network_buyers' => $this->network_buyers,
            'related_suppliers' => $this->related_suppliers,
        ];

        if ($this->supplierRequest) {
            $this->supplierRequest->update($arrayValues);
        } else {
            $this->supplierRequest = SupplierRequest::create($arrayValues);
        }

        $this->supplierRequest->coverages()->sync($this->coverages);

        $this->supplierRequest->activities()->sync($this->activities);

        $this->supplierRequest->segments()->sync($this->segments);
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
