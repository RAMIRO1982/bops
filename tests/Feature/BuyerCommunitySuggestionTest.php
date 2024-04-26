<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('buyer can suggest supplier request', function () {
    // Given we have a buyer and a supplier request
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    // When the buyer suggests the supplier request
    \Pest\Laravel\actingAs($user);

    \Pest\Livewire\livewire(\App\Livewire\BuyerCommunitySuggestion::class, ['supplierRequest' => $supplierRequest])
        ->call('openModal')
        ->set('form.company', $user->company->name)
        ->set('form.phone', $user->whatsapp)
        ->set('form.email', $user->sales_email)
        ->set('form.website', $user->company->website)
        ->set('form.known', 'supplier')
        ->set('form.description', 'I have had it as a supplier')
        ->call('save');

    // Then the suggestion should be saved
    $this->assertDatabaseHas('request_suggestions', [
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $user->id,
        'company' => $user->company->name,
        'phone' => $user->whatsapp,
        'email' => $user->sales_email,
        'website' => $user->company->website,
        'known' => 'supplier',
        'description' => 'I have had it as a supplier',
    ]);
});
