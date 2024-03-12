<?php

namespace App\Livewire;

use App\Livewire\Forms\CompanyRegistrationForm4;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;

class CompanyRegistration4 extends Component
{
    public CompanyRegistrationform4 $form4;
    public $showModal = false;
    public $company;
    public $products;
    public $clients;

    public function mount(): void
    {
        $this->company = auth()->user()->company;
        $this->showModal = $this->company->showRegistrationForm(4);
        $this->form4->setCompany($this->company);
        $this->products = Product::orderBy('description')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->description,
                ];
            });
        $this->clients = $this->company->clients;
    }

    #[On('add-clients')]
    public function addClients($id): void
    {
        $this->form4->addClient($id);
    }

    #[On('remove-clients')]
    public function removeClients(): void
    {
        $this->form4->removeClients();
    }

    #[On('add-products')]
    public function addProducts($id): void
    {
        $this->form4->addProduct($id);
    }

    #[On('remove-products')]
    public function removeProducts(): void
    {
        $this->form4->removeProducts();
    }

    public function storeField(): void
    {
        $this->form4->saveCompany();
    }

    public function save(): void
    {
        $this->form4->saveForm();
        $this->dispatch('next-registration-form')->component(CompanyRegistrationReminder::class);
    }

    public function render()
    {
        return view('livewire.company-registration-4');
    }
}
