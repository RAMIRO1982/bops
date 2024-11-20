<?php

use App\Livewire\SellerSuggestion;
use App\Models\Company;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->supplierRequest = SupplierRequest::factory()->create();
    $this->seller = User::factory()->seller()->create();
    actingAs($this->seller);
});

it('a seller can suggest a its own company in a supplier request', function () {

    // Given we have a seller and a supplier request, when the seller suggests the supplier request
    livewire(SellerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSet('form.company_id', $this->seller->company_id)
        ->assertSet('form.phone', $this->seller->whatsapp)
        ->assertSet('form.email', $this->seller->sales_email)
        ->assertSet('form.website', $this->seller->company->website)
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->seller->id,
        'company_id' => $this->seller->company_id,
        'phone' => $this->seller->whatsapp,
        'email' => $this->seller->sales_email,
        'website' => $this->seller->company->website,
        'description' => 'I have had it as a supplier',
    ]);
});

it('a seller can suggest a new company in a supplier request', function () {

    // Given we have a seller and a supplier request, when the seller suggests the supplier request
    livewire(SellerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', 'Company Name')
        ->assertSet('form.company_id', 'Company Name')
        ->assertSet('form.phone', $this->seller->whatsapp)
        ->assertSet('form.email', $this->seller->sales_email)
        ->call('save');

    // Then the company should be saved
    $this->assertDatabaseHas('companies', ['name' => 'Company Name']);

    $company = Company::where('name', 'Company Name')->first();

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->seller->id,
        'company_id' => $company->id,
        'phone' => $this->seller->whatsapp,
        'email' => $this->seller->sales_email
    ]);
});

it('a seller can see the company confirm modal', function () {
    // Given we have a seller, a supplier request and a company
    $company = Company::factory()->create();

    // When the seller suggests the supplier request, then the seller should see the company confirm modal
    livewire(SellerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', true)
        ->assertSet('form.company_id', $company->id)
        ->assertSee($company->description);
});

it('the seller can see the buyer email in the supplier request details after press send button', function () {
    // Given we have a supplier request and a seller, the seller can see the buyer email in the supplier request details
    livewire(SellerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', 'Company')
        ->assertSet('form.company_id', 'Company')
        ->set('form.phone', '123456789')
        ->assertSet('form.phone', '123456789')
        ->set('form.email', 'john.doe@gmail.com')
        ->assertSet('form.email', 'john.doe@gmail.com')
        ->call('save')
        ->assertSet('suggestionSent', true)
        ->assertSee($this->supplierRequest->purchase_email);
});

