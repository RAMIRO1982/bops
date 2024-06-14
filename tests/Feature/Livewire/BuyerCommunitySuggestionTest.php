<?php

it('a buyer can suggest a new company in a supplier request', function () {
    // Given we have a buyer and a supplier request
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->set('form.company', 'Company Name')
        ->assertSet('form.company', 'Company Name')
        ->assertSet('form.company_id', null)
        ->set('form.phone', '1234567890')
        ->assertSet('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'supplier')
        ->assertSet('form.known', 'supplier')
        ->set('form.website', 'https://company.com')
        ->assertSet('form.website', 'https://company.com')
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
        'phone' => '1234567890',
        'email' => 'company@email.com',
        'website' => 'https://company.com',
        'known' => 'supplier',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a buyer can suggest a stored company in a supplier request', function () {
    // Given we have a buyer, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->set('form.company', $company->name)
        ->assertSet('form.company', $company->name)
        ->set('form.company_id', $company->id)
        ->assertSet('form.company_id', $company->id)
        ->set('form.phone', '1234567890')
        ->assertSet('form.phone', '1234567890')
        ->set('form.email', 'company@email.com')
        ->assertSet('form.email', 'company@email.com')
        ->set('form.known', 'supplier')
        ->assertSet('form.known', 'supplier')
        ->set('form.website', 'https://company.com')
        ->assertSet('form.website', 'https://company.com')
        ->set('form.description', 'I have had it as a supplier')
        ->assertSet('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $user->id,
        'company_id' => $company->id,
        'phone' => '1234567890',
        'email' => 'company@email.com',
        'website' => 'https://company.com',
        'known' => 'supplier',
        'description' => 'I have had it as a supplier',
    ]);
});

it('a buyer can search a stored company', function () {
    // Given we have a buyer, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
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

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the buyer should see the searched companies
    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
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

it('a buyer can see the company confirm modal', function () {
    // Given we have a buyer, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the buyer should see the company confirm modal
    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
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

it('a buyer can confirm a company', function () {
    // Given we have a buyer, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    // Then the buyer can confirm a company
    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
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

it('a buyer can cancel confirm modal', function () {
    // Given we have a buyer, a supplier request and a company
    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $user = \App\Models\User::factory()->create(['need_id' => $needs->id]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $company = \App\Models\Company::factory()->create(['confirmed' => true]);

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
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
