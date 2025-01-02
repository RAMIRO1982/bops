<?php

test('when a request suggestion is created, also is created a notification', function () {
    $supplierRequest = \App\Models\SupplierRequest::factory()->active()->create();
    \App\Models\RequestSuggestion::factory()->recycle($supplierRequest)->create();

    $this->assertDatabaseHas('notifications', [
        'type' => 'App\Notifications\SentRequestSuggestion',
    ]);
});

test('a suggestion can be deleted', function () {
    // Given a supplier request with a suggestion
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => \App\Models\SupplierRequest::factory()->create()->id,
    ]);

    // When the suggestion is deleted
    $requestSuggestion->delete();

    // Then the suggestion is not in the database
    $this->assertDatabaseMissing('request_suggestions', [
        'id' => $requestSuggestion->id,
    ]);
});
