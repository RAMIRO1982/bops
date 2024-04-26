<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can see the buyer email in the supplier request details', function () {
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
        ->assertSee($supplierRequest->user->email);
});
