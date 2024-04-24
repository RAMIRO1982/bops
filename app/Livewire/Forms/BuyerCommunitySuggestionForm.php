<?php

namespace App\Livewire\Forms;

use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Livewire\Attributes\Rule;
use Livewire\Form;

class BuyerCommunitySuggestionForm extends Form
{
    public $supplierRequest;

    #[Rule('required')]
    public $company;

    #[Rule('required')]
    public $phone;

    #[Rule(['required', 'email'])]
    public $email;

    public $known;

    #[Rule('nullable', 'url')]
    public $website;
    public $description;

    public function setSupplierRequest(SupplierRequest $supplierRequest): void
    {
        $this->supplierRequest = $supplierRequest;
        $this->company = auth()->user()->company->name;
        $this->email = auth()->user()->sales_email;
        $this->phone = auth()->user()->whatsapp;
        $this->website = auth()->user()->company->website;
    }

    public function save(): void
    {
        $this->validate();

        RequestSuggestion::create([
            'supplier_request_id' => $this->supplierRequest->id,
            'user_id' => \Auth::id(),
            'company' => $this->company,
            'phone' => $this->phone,
            'email' => $this->email,
            'known' => $this->known,
            'website' => $this->website,
            'description' => $this->description,

        ]);

        $this->company = '';
        $this->phone = '';
        $this->email = '';
        $this->website = '';
        $this->known = '';
        $this->description = '';
    }
}
