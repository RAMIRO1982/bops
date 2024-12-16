<?php

use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('if a seller can access the buyer suggestion form, he should be redirected to the seller suggestion form', function () {
    $supplierRequest = SupplierRequest::factory()->create();
    $seller = User::factory()->seller()->create();
    actingAs($seller);

    get(route('buyer-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertRedirect(route('seller-suggestion', $supplierRequest));
});

test('buyer sees a message if the supplier request is finished', function () {
    $supplierRequest = SupplierRequest::factory()->finished()->create();

    $buyer = User::factory()->buyer()->create();
    actingAs($buyer);

    get(route('buyer-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertSee(__('This request is already finished'));
});

test('buyer can access the buyer suggestion form', function () {
    $supplierRequest = SupplierRequest::factory()->active()->create();

    $buyer = User::factory()->buyer()->create();
    actingAs($buyer);

    get(route('buyer-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertStatus(200)
        ->assertSee(__('Supplier Suggestion'))
        ->assertSee(__('Return to Supplier Requests'));
});
