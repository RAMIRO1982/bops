<?php

test('a supplier request can be deleted', function () {
    // Given a supplier request related to a request suggestion
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create();
    $supplierRequest->suggestions()->save($requestSuggestion);

    // When the supplier request is deleted
    $supplierRequest->delete();

    // Then the supplier request and the relationship should be deleted
    $this->assertDatabaseMissing('supplier_requests', ['id' => $supplierRequest->id]);
    $this->assertDatabaseMissing('request_suggestions', ['supplier_request_id' => $requestSuggestion->id]);
});
