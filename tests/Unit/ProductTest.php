<?php

test('a product can be deleted', function () {
    // Given a product related to a company
    $product = \App\Models\Product::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $product->companies()->attach($company);

    // When the product is deleted
    $product->delete();

    // Then the product and the relationship should be deleted
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
    $this->assertDatabaseMissing('company_product', ['product_id' => $product->id]);
});
