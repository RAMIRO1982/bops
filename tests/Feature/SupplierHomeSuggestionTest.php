<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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
