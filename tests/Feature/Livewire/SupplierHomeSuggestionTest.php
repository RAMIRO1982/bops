<?php

use App\Livewire\SupplierHomeSuggestion;
use App\Models\Company;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->supplierRequest = SupplierRequest::factory()->create();
    $this->user = User::factory()->seller()->create();

    actingAs($this->user);
});

it('the seller can see the buyer email in the supplier request details after press send button', function () {
    // Given we have a supplier request and a seller, the seller can see the buyer email in the supplier request details
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', 'Company')
        ->assertSet('form.company_name', 'Company')
        ->set('form.phone', '123456789')
        ->assertSet('form.phone', '123456789')
        ->set('form.email', 'johndoe@gmail.com')
        ->assertSet('form.email', 'johndoe@gmail.com')
        ->call('save')
        ->assertDispatched('update-supplier-request-table')
        ->assertSet('sentApplication', true)
        ->assertSee($this->supplierRequest->purchase_email);
});

it('the seller cannot see the buyer email in the supplier request details after press send button when the supplier request does not have contact email', function () {
    // Given we have a supplier request and a seller
    $this->supplierRequest->update(['purchase_email' => null]);

    // The seller can see the buyer email in the supplier request details
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', 'Company')
        ->assertSet('form.company_name', 'Company')
        ->set('form.phone', '123456789')
        ->assertSet('form.phone', '123456789')
        ->set('form.email', 'johndoe@gmail.com')
        ->assertSet('form.email', 'johndoe@gmail.com')
        ->call('save')
        ->assertSet('sentApplication', false)
        ->assertDontSee($this->supplierRequest->purchase_email);
});

it('a seller can suggest a its own company in a supplier request', function () {
    // Given we have a seller and a supplier request, when the seller suggests the supplier request
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->assertSet('form.company_name', $this->user->company->name)
        ->assertSet('form.company_id', $this->user->company->id)
        ->assertSet('form.phone', $this->user->whatsapp)
        ->assertSet('form.email', $this->user->sales_email)
        ->assertSet('form.website', $this->user->company->website)
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->user->id,
        'company_id' => $this->user->company->id,
        'phone' => $this->user->whatsapp,
        'email' => $this->user->sales_email,
        'website' => $this->user->company->website,
        'description' => 'I have had it as a supplier',
    ]);
});

it('a seller can suggest a new company in a supplier request', function () {
    // Given we have a seller and a supplier request, when the seller suggests the supplier request
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', 'Company Name')
        ->assertSet('form.company_name', 'Company Name')
        ->set('form.company_id', null)
        ->assertSet('form.phone', $this->user->whatsapp)
        ->assertSet('form.email', $this->user->sales_email)
        ->set('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the company should be saved
    $this->assertDatabaseHas('companies', [
        'name' => 'Company Name',
        'website' => 'https://company.com',
    ]);

    $company = Company::where('name', 'Company Name')->first();

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->user->id,
        'company_id' => $company->id,
        'phone' => $this->user->whatsapp,
        'email' => $this->user->sales_email,
        'website' => 'https://company.com',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a seller can see the company confirm modal', function () {
    // Given we have a seller, a supplier request and a company
    $company = Company::factory()->confirmed()->create();

    // When the seller suggests the supplier request, then the seller should see the company confirm modal
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', true)
        ->assertSee($company->description);
});

it('a seller can confirm a company', function () {
    // Given we have a seller, a supplier request and a company
    $company = Company::factory()->confirmed()->create();

    // When the seller suggests the supplier request, then the seller can confirm a company
    livewire(SupplierHomeSuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->call('confirmCompany')
        ->assertSet('showConfirmationModal', false)
        ->assertSet('form.company_id', $company->id);
});
