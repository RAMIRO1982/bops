<?php

use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('if a buyer want to access the seller suggestion form, he should be redirected to the buyer suggestion form', function () {
    $supplierRequest = SupplierRequest::factory()->create();
    $buyer = User::factory()->buyer()->create();
    actingAs($buyer);

    get(route('seller-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertRedirect(route('buyer-suggestion', $supplierRequest));
});

test('seller sees a message if the supplier request is finished', function () {
    $supplierRequest = SupplierRequest::factory()->finished()->create();

    $seller = User::factory()->seller()->create();
    actingAs($seller);

    get(route('seller-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertSee(__('This request is already finished'));
});

test('seller can access the seller suggestion form', function () {
    $supplierRequest = SupplierRequest::factory()->active()->create();

    $seller = User::factory()->seller()->create();
    actingAs($seller);

    get(route('seller-suggestion', ['supplierRequest' => $supplierRequest->id]))
        ->assertStatus(200)
        ->assertSee(__('Supplier request'))
        ->assertSee(__('Back to Active Sales Opportunities'));
});
