<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Rules\RequiredForSellerRule;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CompanyRegistrationForm4 extends Form
{
    public Company $company;

    #[Rule(['nullable', 'max:1000'])]
    public $differential;

    #[Rule(['nullable', 'max:255'])]
    public $video_link;

    #[Rule(['nullable', 'max:255'])]
    public $catalog;

    //    #[Validate(new RequiredForSellerRule())]
    public $products;

    //    #[Validate(new RequiredForSellerRule())]
    public $clients;

    public function setCompany(Company $company): void
    {
        $this->company = $company;
        $this->differential = $company->differential;
        $this->video_link = $company->video_link;
        $this->catalog = $company->catalog;
        $this->products = $company->products->pluck('id')->toArray();
        $this->clients = $company->clients->pluck('id')->toArray();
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
            if (! $this->company->products()->where('product_id', $productId)->exists()) {
                $this->company->products()->attach($productId);
            }
        }

        foreach ($this->clients as $clientId) {
            if (! $this->company->clients()->where('client_id', $clientId)->exists()) {
                $this->company->clients()->attach($clientId);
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
        if (! $this->company->clients()->where('client_id', $id)->exists()) {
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
        if (! $this->company->products()->where('product_id', $id)->exists()) {
            $this->company->products()->attach($id);
            $this->products = $this->company->products->pluck('id')->toArray();
        }
    }

    public function removeProducts(): void
    {
        $this->products = [];
        $this->company->products()->detach();
    }
}
