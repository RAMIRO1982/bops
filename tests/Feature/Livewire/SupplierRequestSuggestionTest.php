<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('see supplier request details', function () {
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $coverage = \App\Models\Coverage::factory()->create();
    $supplierRequest->coverages()->attach($coverage);

    $activity = \App\Models\Activity::factory()->create();
    $supplierRequest->activities()->attach($activity);

    \Pest\Laravel\actingAs($supplierRequest->user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->assertSee('Request Details')
        ->assertSee($supplierRequest->required_product)
        ->assertSee($supplierRequest->coverages->first()->coverageable->name)
        ->assertSee($supplierRequest->purchase_email)
        ->assertSee($supplierRequest->activities()->first()->description)
        ->assertSee(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type])
        ->assertSee($supplierRequest->description);
});

test('see supplier request suggestions', function () {
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id
    ]);

    \Pest\Laravel\actingAs($supplierRequest->user);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->assertSee('Supplier information')
        ->assertSee($suggestion->company)
        ->assertSee($suggestion->email)
        ->assertSee($suggestion->phone)
        ->assertSee(\App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known])
        ->assertSee($suggestion->website)
        ->assertSee($suggestion->description)
        ->assertSee($suggestion->user->name)
        ->assertSee($suggestion->user->company->name)
        ->assertSee($suggestion->created_at->diffForHumans());
});
