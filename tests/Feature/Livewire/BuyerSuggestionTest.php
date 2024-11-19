<?php

use App\Livewire\BuyerSuggestion;
use App\Models\Company;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->buyer()->create();
    actingAs($this->user);

    $this->supplierRequest = SupplierRequest::factory()->create();
});
it('a buyer can suggest a new company in a supplier request', function () {
    // Given we have a buyer and a supplier request, when the buyer suggests the supplier request
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', 'Company Name')
        ->assertSet('form.company_id', 'Company Name')
        ->set('form.phone', '1234567890')
        ->assertSet('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'ads')
        ->assertSet('form.known', 'ads')
        ->set('form.website', 'https://company.com')
        ->assertSet('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save')
        ->assertHasNoErrors();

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
        'phone' => '1234567890',
        'email' => 'company@email.com',
        'website' => 'https://company.com',
        'known' => 'ads',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a buyer can suggest a stored company in a supplier request', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->create();

    // When the buyer suggests the supplier request
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', $company->id)
        ->assertSet('form.company_id', $company->id)
        ->call('save')
        ->assertHasNoErrors();

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->user->id,
        'company_id' => $company->id,
        'phone' => null,
        'email' => null,
        'website' => null,
        'known' => null,
        'description' => null,
    ]);
});

it('if a buyer suggest a stored company without a website, the website should be updated', function () {
    // Given we have a buyer, a supplier request and a company without a website
    $company = Company::factory()->create(['website' => null]);

    // When the buyer suggests the supplier request
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', $company->id)
        ->assertSet('form.company_id', $company->id)
        ->set('form.website', 'https://company.com')
        ->assertSet('form.website', 'https://company.com')
        ->call('save')
        ->assertHasNoErrors();

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->user->id,
        'company_id' => $company->id,
        'website' => 'https://company.com',
        'phone' => null,
        'email' => null,
        'known' => null,
        'description' => null,
    ]);

    // Then the company should be updated
    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'website' => 'https://company.com',
    ]);
});

it('a buyer can see the company confirm modal', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->create();

    // When the buyer suggests the supplier request, then the buyer should see the company confirm modal
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', true)
        ->assertSee($company->name)
        ->assertSee($company->description);
});

it('a buyer cannot see the company confirm modal if the company does not have description', function () {
    // Given we have a buyer, a supplier request and a company without description
    $company = Company::factory()->create(['description' => null]);

    // When the buyer suggests the supplier request, then the buyer should not see the company confirm modal
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', false);
});

it('a buyer can confirm a company', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->create();

    // When the buyer suggests the supplier request, then the buyer can confirm a company
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->call('confirmCompany')
        ->assertSet('showConfirmationModal', false)
        ->assertSet('form.company_id', $company->id);
});

test('if the buyer suggest a supplier whose was also his supplier, then he can leave a review if he already did not do so', function () {
    // Given we have a buyer, a supplier request and a company
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', 'Company Name')
        ->set('form.known', 'supplier')
        ->call('save')
        ->assertDispatched('rate-suggested-company');
});

test('users cannot insert descriptions longer that 1000 characters', function () {
    // Given we have a buyer, a supplier request and a company, when the buyer add a big description, then an error message should be shown
    livewire(BuyerSuggestion::class, ['supplierRequest' => $this->supplierRequest])
        ->set('form.company_id', 'Company Name')
        ->set('form.description', str_repeat('a', 1001))
        ->call('save')
        ->assertHasErrors('form.description');
});
