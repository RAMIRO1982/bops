<?php

use App\Livewire\BuyerCommunitySuggestion;
use App\Models\Company;
use App\Models\SupplierRequest;
use App\Models\User;
use function Pest\Laravel\actingAs, Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->buyer()->create();
    actingAs($this->user);

    $this->supplierRequest = SupplierRequest::factory()->create();
});
it('a buyer can suggest a new company in a supplier request', function () {
    // Given we have a buyer and a supplier request, when the buyer suggests the supplier request
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', 'Company Name')
        ->assertSet('form.company', 'Company Name')
        ->assertSet('form.company_id', null)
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
        ->assertDispatched('notify');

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
    $company = Company::factory()->confirmed()->create();

    // When the buyer suggests the supplier request
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->set('form.company_id', $company->id)
        ->assertSet('form.company_id', $company->id)
        ->set('form.phone', '1234567890')
        ->assertSet('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'colleagues')
        ->assertSet('form.known', 'colleagues')
        ->set('form.website', 'https://company.com')
        ->assertSet('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save')
        ->assertDispatched('notify');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $this->supplierRequest->id,
        'user_id' => $this->user->id,
        'company_id' => $company->id,
        'phone' => '1234567890',
        'email' => 'company@email.com',
        'website' => 'https://company.com',
        'known' => 'colleagues',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a buyer can search a stored company', function () {
    // Given we have a buyer, a supplier request and a company
    $companyWithB = Company::factory()->confirmed()->create(['name' => 'Company B']);
    $companyWithW = Company::factory()->confirmed()->create(['name' => 'Company W']);
    $companyWithZ = Company::factory()->confirmed()->create(['name' => 'Company Z']);

    // When the buyer suggests the supplier request, then the buyer should see the searched companies
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', 'B')
        ->assertSet('form.company', 'B')
        ->call('search')
        ->assertSee($companyWithB->name)
        ->assertDontSee($companyWithW->name)
        ->assertDontSee($companyWithZ->name)
        ->set('form.company', 'Company')
        ->assertSet('form.company', 'Company')
        ->call('search')
        ->assertSee($companyWithB->name)
        ->assertSee($companyWithW->name)
        ->assertSee($companyWithZ->name);
});

it('a buyer can see the company confirm modal', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->confirmed()->create();

    // When the buyer suggests the supplier request, then the buyer should see the company confirm modal
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->call('search')
        ->assertSee($company->name)
        ->call('openConfirmCompany', $company->id)
        ->assertSet('showConfirm', true)
        ->assertSee($company->name)
        ->assertSee($company->description);
});

it('a buyer can confirm a company', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->confirmed()->create();

    // When the buyer suggests the supplier request, then the buyer can confirm a company
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->call('search')
        ->assertSee($company->name)
        ->call('openConfirmCompany', $company->id)
        ->assertSet('showConfirm', true)
        ->assertSee($company->name)
        ->assertSee($company->description)
        ->call('confirm')
        ->assertSet('showConfirm', false)
        ->assertSet('form.company_id', $company->id);
});

it('a buyer can cancel confirm modal', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->confirmed()->create();

    // When the buyer suggests the supplier request
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->call('search')
        ->assertSee($company->name)
        ->call('openConfirmCompany', $company->id)
        ->assertSet('showConfirm', true)
        ->assertSee($company->name)
        ->assertSee($company->description)
        ->call('hideConfirm')
        ->assertSet('showConfirm', false);
});

test('if the buyer suggest a supplier whose was also his supplier, then he can leave a review if he already did not do so', function () {
    // Given we have a buyer, a supplier request and a company
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', 'Company Name')
        ->set('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'supplier')
        ->set('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->call('save')
        ->assertDispatched('rate-suggested-company');
});

test('users cannot insert descriptions longer that 1000 characters', function () {
    // Given we have a buyer, a supplier request and a company, when the buyer add a big description, then an error message should be shown
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company', 'Company Name')
        ->set('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'supplier')
        ->set('form.website', 'https://company.com')
        ->set('form.description', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
        ->call('save')
        ->assertHasErrors('form.description');
});
