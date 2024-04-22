<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Rule;
use Livewire\Form;

class ProfileCompanyForm extends Form
{
    public $company;

    #[Rule(['required'])]
    public $name = '';

    #[Rule(['nullable'])]
    public $description = '';

    #[Rule(['nullable', 'boolean'])]
    public $public = '';

    #[Rule(['boolean'])]
    public $multinational = '';

    #[Rule(['nullable', 'url'])]
    public $website = '';

    #[Rule(['nullable'])]
    public $type_clients = '';

    #[Rule(['nullable', 'integer', 'min:1500'])]
    public $foundation_year = '';

    #[Rule(['required', 'integer'])]
    public $sales = '';

    #[Rule(['required', 'integer'])]
    public $employees = '';

    #[Rule(['nullable'])]
    public $tax_id = '';

    #[Rule(['nullable'])]
    public $address = '';

    #[Rule(['nullable'])]
    public $differential = '';

    #[Rule(['nullable', 'url'])]
    public $video_link = '';

    #[Rule(['nullable'])]
    public $logo = '';

    public $industry = '';
    public $segments = [];
    public $activities = [];
    public $locations = [];
    public $coverages = [];
    public $products = [];
    public $clients = [];
    public $business_challenges = [];
    public $purchasing_challenges = [];
    public $sales_challenges = [];
    public $certifications = [];
    public $payments = [];
    public $purchasing_segments = [];

    public function setCompany($company): void
    {
        $this->company = $company;
        $this->name = $company->name;
        $this->description = $company->description;
        $this->public = $company->public;
        $this->multinational = $company->multinational;
        $this->website = $company->website;
        $this->foundation_year = $company->foundation_year;
        $this->type_clients = $company->type_clients;
        $this->sales = $company->sales;
        $this->employees = $company->employees;
        $this->tax_id = $company->tax_id;
        $this->address = $company->address;
        $this->differential = $company->differential;
        $this->video_link = $company->video_link;
        $this->industry = ($company->segments->count() > 0 ) ? $company->segments->first()->industry_id : null;
        $this->segments = $company->segments->pluck('id')->toArray();
        $this->activities = $company->activities->pluck('id')->toArray();
        $this->locations = $company->locations->pluck('id')->toArray();
        $this->coverages = $company->coverages->pluck('id')->toArray();
        $this->products = $company->products->pluck('id')->toArray();
        $this->clients = $company->clients->pluck('id')->toArray();
//        $this->business_challenges = $company->businessChallenges->pluck('id')->toArray();
//        $this->purchasing_challenges = $company->purchasingChallenges->pluck('id')->toArray();
//        $this->sales_challenges = $company->salesChallenges->pluck('id')->toArray();
        $this->certifications = $company->certifications->pluck('id')->toArray();
        $this->payments = $company->payments->pluck('id')->toArray();
        $this->purchasing_segments = auth()->user()->purchasingSegments->pluck('id')->toArray();
    }

    public function updateCompany(): void
    {
        $this->company->update([
            'name' => $this->name,
            'description' => $this->description,
            'public' => $this->public,
            'multinational' => $this->multinational,
            'website' => $this->website,
            'type_clients' => $this->type_clients,
            'foundation_year' => $this->foundation_year,
            'sales' => $this->sales,
            'employees' => $this->employees,
            'tax_id' => $this->tax_id,
            'address' => $this->address,
            'differential' => $this->differential,
            'video_link' => $this->video_link
        ]);

        if (!empty($this->logo)) {
            $logoName = $this->logo->store('logos');

            $this->company->update([
                'logo' => $logoName,
            ]);
        }

        foreach ($this->segments as $segmentId) {
            if (!$this->company->segments()->where('segment_id', $segmentId)->exists()) {
                $this->company->segments()->attach($segmentId);
            }
        }

        foreach ($this->activities as $activityId) {
            if (!$this->company->activities()->where('activity_id', $activityId)->exists()) {
                $this->company->activities()->attach($activityId);
            }
        }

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

        foreach ($this->products as $productId) {
            if (!$this->company->products()->where('product_id', $productId)->exists()) {
                $this->company->products()->attach($productId);
            }
        }

        foreach ($this->clients as $clientId) {
            if (!$this->company->clients()->where('client_id', $clientId)->exists()) {
                $this->company->clients()->attach($clientId);
            }
        }

        foreach ($this->business_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }

        foreach ($this->purchasing_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }

        foreach ($this->sales_challenges as $challengeId) {
            if (!$this->company->challenges()->where('challenge_id', $challengeId)->exists()) {
                $this->company->challenges()->attach($challengeId);
            }
        }

        foreach ($this->certifications as $certificationId) {
            if (!$this->company->certifications()->where('certification_id', $certificationId)->exists()) {
                $this->company->certifications()->attach($certificationId);
            }
        }

        foreach ($this->payments as $paymentId) {
            if (!$this->company->payments()->where('payment_id', $paymentId)->exists()) {
                $this->company->payments()->attach($paymentId);
            }
        }

        foreach ($this->purchasing_segments as $segmentId) {
            if (!auth()->user()->purchasingSegments()->where('segment_id', $segmentId)->exists()) {
                auth()->user()->purchasingSegments()->attach($segmentId);
            }
        }
    }

    public function addSegment($id): void
    {
        if (!$this->company->segments()->where('segment_id', $id)->exists()) {
            $this->company->segments()->attach($id);
            $this->segments = $this->company->segments->pluck('id')->toArray();
        }
    }

    public function removeSegments(): void
    {
        $this->segments = [];
        $this->company->segments()->detach();
    }

    public function addActivity($id): void
    {
        if (!$this->company->activities()->where('activity_id', $id)->exists()) {
            $this->company->activities()->attach($id);
            $this->activities = $this->company->activities->pluck('id')->toArray();
        }
    }

    public function removeActivities(): void
    {
        $this->activities = [];
        $this->company->activities()->detach();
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

    public function addClient($id): void
    {
        if (!$this->company->clients()->where('client_id', $id)->exists()) {
            $this->company->clients()->attach($id);
            $this->clients = $this->company->clients->pluck('id')->toArray();
        }
    }

    public function removeClients(): void
    {
        $this->clients = [];
        $this->company->clients()->detach();
    }

    public function addProduct($id): void
    {
        if (!$this->company->products()->where('product_id', $id)->exists()) {
            $this->company->products()->attach($id);
            $this->products = $this->company->products->pluck('id')->toArray();
        }
    }

    public function removeProducts(): void
    {
        $this->products = [];
        $this->company->products()->detach();
    }

    public function addBusinessChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->business_challenges = $this->company->businessChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removeBusinessChallenges(): void
    {
        $this->business_challenges = [];
        $challenges = $this->company->businessChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function addPurchasingChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->purchasing_challenges = $this->company->purchasingChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removePurchasingChallenges(): void
    {
        $this->purchasing_challenges = [];
        $challenges = $this->company->purchasingChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function addSalesChallenge($id): void
    {
        if (!$this->company->challenges()->where('challenge_id', $id)->exists()) {
            $this->company->challenges()->attach($id);
            $this->sales_challenges = $this->company->salesChallenges()->pluck('challenges.id')->toArray();
        }
    }

    public function removeSalesChallenges(): void
    {
        $this->sales_challenges = [];
        $challenges = $this->company->salesChallenges()->pluck('challenges.id')->toArray();
        $this->company->challenges()->wherePivotIn('challenge_id', $challenges)->detach();
    }

    public function addCertification($id): void
    {
        if (!$this->company->certifications()->where('certification_id', $id)->exists()) {
            $this->company->certifications()->attach($id);
            $this->certifications = $this->company->certifications()->pluck('certifications.id')->toArray();
        }
    }

    public function removeCertifications(): void
    {
        $this->certifications = [];
        $this->company->certifications()->detach();
    }

    public function addPayment($id): void
    {
        if (!$this->company->payments()->where('payment_id', $id)->exists()) {
            $this->company->payments()->attach($id);
            $this->payments = $this->company->payments()->pluck('payments.id')->toArray();
        }
    }

    public function addPurchasingSegment($id): void
    {
        if (!auth()->user()->purchasingSegments()->where('segment_id', $id)->exists()) {
            auth()->user()->purchasingSegments()->attach($id);
            $this->purchasing_segments = auth()->user()->purchasingSegments->pluck('id')->toArray();
        }
    }

    public function removePurchasingSegments(): void
    {
        $this->purchasing_segments = [];
        auth()->user()->purchasingSegments()->detach();
    }

    public function removePayments(): void
    {
        $this->payments = [];
        $this->company->payments()->detach();
    }
}
