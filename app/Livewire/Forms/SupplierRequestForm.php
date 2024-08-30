<?php

namespace App\Livewire\Forms;

use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\SentSupplierRequest;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Rule;
use Livewire\Form;

class SupplierRequestForm extends Form
{
    public $supplierRequest = null;

    #[Rule('required')]
    public $required_product;

    #[Rule('required')]
    public $coverages = [];

    #[Rule(['nullable', 'email'])]
    public $purchase_email;

    #[Rule(['required', 'array'])]
    #[Rule('max:3', as: ' ')]
    public $segments = [];
    public $activities = [];
    public $request_type;

    #[Rule(['required', 'max:1000'])]
    public $description;

    public $network_buyers = true;
    public $related_suppliers = false;

    public function boot(): void
    {
        $this->withValidator(function ($validator) {
            $validator->after(function ($validator) {
                if (!$this->network_buyers && !$this->related_suppliers) {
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
        $this->network_buyers = $this->supplierRequest->network_buyers === 1;
        $this->related_suppliers = $this->supplierRequest->related_suppliers === 1;
        $this->coverages = $this->supplierRequest->coverages->pluck('id')->toArray();
        $this->activities = $this->supplierRequest->activities->pluck('id')->toArray();
        $this->segments = $this->supplierRequest->segments->pluck('id')->toArray();
    }

    public function save(): void
    {
        $this->validate();

        if($this->supplierRequest) {
            $this->supplierRequest->update([
                'required_product' => $this->required_product,
                'purchase_email' => $this->purchase_email,
                'request_type' => $this->request_type,
                'description' => $this->description,
                'network_buyers' => $this->network_buyers,
                'related_suppliers' => $this->related_suppliers,
            ]);
        } else {
            $this->supplierRequest = SupplierRequest::create([
                'user_id' => \Auth::id(),
                'required_product' => $this->required_product,
                'purchase_email' => $this->purchase_email,
                'request_type' => $this->request_type,
                'description' => $this->description,
                'network_buyers' => $this->network_buyers,
                'related_suppliers' => $this->related_suppliers,
            ]);

            $notification = Notification::locale(auth()->user()->locale);

            if ($this->related_suppliers == 1) {

                $sellers = User::where('id', '!=', \Auth::id())
                    ->whereHas('need', function ($need) {
                        $need->where('type', 'seller');
                    })
                    ->whereHas('company.segments', function ($segment) {
                        $segment->whereIn('segment_id', $this->segments);
                    })
                    ->get();

                $notification->send($sellers, new SentSupplierRequest($this->supplierRequest));
            }

            if ($this->network_buyers == 1) {

                $buyers = User::where('id', '!=', \Auth::id())
                    ->whereHas('need', function ($need) {
                        $need->where('type', 'buyer');
                    })
                    ->whereHas('purchasingSegments', function ($segment) {
                        $segment->whereIn('segment_id', $this->segments);
                    })
                    ->get();

                $notification->send($buyers, new SentSupplierRequest($this->supplierRequest));
            }
        }

        $this->supplierRequest->coverages()->detach();
        foreach ($this->coverages as $coverageId) {
            $this->supplierRequest->coverages()->attach($coverageId);
        }

        $this->supplierRequest->activities()->detach();
        foreach ($this->activities as $activityId) {
            $this->supplierRequest->activities()->attach($activityId);
        }

        $this->supplierRequest->segments()->detach();
        foreach ($this->segments as $segmentId) {
            $this->supplierRequest->segments()->attach($segmentId);
        }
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
