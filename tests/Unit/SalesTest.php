<?php

test('sales can be deleted', function () {
    // Given we have a sale with search conditions
    $sale = \App\Models\Sale::factory()->create();
    $sale->searchConditions()->create(['condition' => '1=1']);

    // When we delete the sale
    $sale->delete();

    // Then the sale and search conditions should be deleted
    $this->assertDatabaseMissing('sales', ['id' => $sale->id]);
    $this->assertDatabaseMissing('search_conditions', ['conditionable_id' => $sale->id]);
});
