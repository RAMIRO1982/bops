<?php

use App\Livewire\BuyerCommunitySuggestion;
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
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', 'Company Name')
        ->assertSet('form.company_name', 'Company Name')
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
    $company = Company::factory()->create();

    // When the buyer suggests the supplier request
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', $company->name)
        ->assertSet('form.company_name', $company->name)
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

it('if a buyer suggest a stored company without a website, the website should be updated', function () {
    // Given we have a buyer, a supplier request and a company without a website
    $company = Company::factory()->create([
        'website' => null,
    ]);

    // When the buyer suggests the supplier request
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', $company->name)
        ->assertSet('form.company_name', $company->name)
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
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', true)
        ->assertSee($company->name)
        ->assertSee($company->description);
});

it('a buyer cannot see the company confirm modal if the company does not have description', function () {
    // Given we have a buyer, a supplier request and a company without description
    $company = Company::factory()->create([
        'description' => null,
    ]);

    // When the buyer suggests the supplier request, then the buyer should not see the company confirm modal
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->assertSet('showConfirmationModal', false)
        ->assertSet('form.company_id', $company->id)
        ->assertSet('form.company_name', $company->name);
});

it('a buyer cannot see the company confirm modal if the company does not exist', function () {
    // When the buyer suggests the supplier request, then the buyer should not see the company confirm modal
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', 'Company Name')
        ->assertSet('showConfirmationModal', false)
        ->assertSet('form.company_id', null)
        ->assertSet('form.company_name', 'Company Name');
});

it('a buyer can confirm a company', function () {
    // Given we have a buyer, a supplier request and a company
    $company = Company::factory()->create();

    // When the buyer suggests the supplier request, then the buyer can confirm a company
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->dispatch('open-company-confirmation-modal', $company->id)
        ->call('confirmCompany')
        ->assertSet('showConfirmationModal', false)
        ->assertSet('form.company_id', $company->id)
        ->assertSet('form.company_name', $company->name);
});

test('if the buyer suggest a supplier whose was also his supplier, then he can leave a review if he already did not do so', function () {
    // Given we have a buyer, a supplier request and a company
    livewire(BuyerCommunitySuggestion::class)
        ->call('openModal', $this->supplierRequest->id)
        ->set('form.company_name', 'Company Name')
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
        ->set('form.company_name', 'Company Name')
        ->set('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'supplier')
        ->set('form.website', 'https://company.com')
        ->set('form.description', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
        ->call('save')
        ->assertHasErrors('form.description');
});
