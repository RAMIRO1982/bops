<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm4 extends Form
{
    public Company $company;

    #[Validate(['nullable'])]
    public $differential;

    #[Validate(['nullable', 'url'])]
    public $video_link;
    public $catalog;

    #[Validate(new RequiredForSellerRule())]
    public $products;

    #[Validate(new RequiredForSellerRule())]
    public $clients;
    public $purchasing_segments;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->differential = $company->differential;
        $this->video_link = $company->video_link;
        $this->catalog = $company->catalog;
        $this->products = $company->products->pluck('id')->toArray();
        $this->clients = $company->clients->pluck('id')->toArray();
        $this->purchasing_segments = auth()->user()->purchasingSegments->pluck('id')->toArray();
    }

    #[On('save-company-registration-form-4')]
    public function saveCompany(): void
    {
        $this->company->update([
            'differential' => $this->differential,
            'video_link' => $this->video_link,
            'catalog' => $this->catalog,
        ]);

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

        foreach ($this->purchasing_segments as $segmentId) {
            if (!auth()->user()->purchasingSegments()->where('segment_id', $segmentId)->exists()) {
                auth()->user()->purchasingSegments()->attach($segmentId);
            }
        }
    }

    public function saveForm(): void
    {
        $this->validate();
        $this->saveCompany();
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
}
