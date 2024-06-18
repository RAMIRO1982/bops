<?php

it('the seller can see the buyer email in the supplier request details after press send button', function () {
    // Given we have a supplier request and a seller
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $need = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);
    $user = \App\Models\user::factory()->create([
        'need_id' => $need->id,
    ]);

    // The seller can see the buyer email in the supplier request details
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->set('form.company', 'Company')
        ->assertSet('form.company', 'Company')
        ->set('form.phone', '123456789')
        ->assertSet('form.phone', '123456789')
        ->set('form.email', 'johndoe@gmail.com')
        ->assertSet('form.email', 'johndoe@gmail.com')
        ->call('save')
        ->assertSet('sentApplication', true)
        ->assertSee($supplierRequest->purchase_email);
});

it('the seller cannot see the buyer email in the supplier request details after press send button when the supplier request does not have contact email', function () {
    // Given we have a supplier request and a seller
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'purchase_email' => null,
    ]);
    $need = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);
    $user = \App\Models\user::factory()->create([
        'need_id' => $need->id,
    ]);

    // The seller can see the buyer email in the supplier request details
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->set('form.company', 'Company')
        ->assertSet('form.company', 'Company')
        ->set('form.phone', '123456789')
        ->assertSet('form.phone', '123456789')
        ->set('form.email', 'johndoe@gmail.com')
        ->assertSet('form.email', 'johndoe@gmail.com')
        ->call('save')
        ->assertSet('sentApplication', false)
        ->assertDontSee($supplierRequest->purchase_email);
});

it('a seller can suggest a its own company in a supplier request', function () {
    // Given we have a seller and a supplier request
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->assertSet('form.company', $user->company->name)
        ->assertSet('form.company_id', $user->company->id)
        ->assertSet('form.phone', $user->whatsapp)
        ->assertSet('form.email', $user->sales_email)
        ->assertSet('form.website', $user->company->website)
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $user->id,
        'company_id' => $user->company->id,
        'phone' => $user->whatsapp,
        'email' => $user->sales_email,
        'website' => $user->company->website,
        'description' => 'I have had it as a supplier',
    ]);
});

it('a seller can suggest a new company in a supplier request', function () {
    // Given we have a seller and a supplier request
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->set('form.company', 'Company Name')
        ->assertSet('form.company', 'Company Name')
        ->set('form.company_id', null)
        ->assertSet('form.phone', $user->whatsapp)
        ->assertSet('form.email', $user->sales_email)
        ->set('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the company should be saved
    $this->assertDatabaseHas('companies', [
        'name' => 'Company Name',
        'website' => 'https://company.com',
    ]);

    $company = \App\Models\Company::where('name', 'Company Name')->first();

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $user->id,
        'company_id' => $company->id,
        'phone' => $user->whatsapp,
        'email' => $user->sales_email,
        'website' => 'https://company.com',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a seller can search a stored company', function () {
    // Given we have a seller, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $companyWithB = \App\Models\Company::factory()->create([
        'name' => 'Company B',
        'confirmed' => true
    ]);
    $companyWithW = \App\Models\Company::factory()->create([
        'name' => 'Company W',
        'confirmed' => true
    ]);
    $companyWithZ = \App\Models\Company::factory()->create([
        'name' => 'Company Z',
        'confirmed' => true
    ]);

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the seller should see the searched companies
    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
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

it('a seller can see the company confirm modal', function () {
    // Given we have a seller, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the seller should see the company confirm modal
    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->call('search')
        ->assertSee($company->name)
        ->call('openConfirmCompany', $company->id)
        ->assertSet('showConfirm', true)
        ->assertSee($company->name)
        ->assertSee($company->description);
});

it('a seller can confirm a company', function () {
    // Given we have a seller, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the seller can confirm a company
    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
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

it('a seller can cancel confirm modal', function () {
    // Given we have a seller, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'seller']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the seller suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierHomeSuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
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
