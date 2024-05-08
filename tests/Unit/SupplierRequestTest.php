<?php

test('a supplier request can be deleted', function () {
    // Given a supplier request related to a request suggestion, segment, coverage, activity and user
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();
    $requestSuggestion = \App\Models\RequestSuggestion::factory()->create();
    $supplierRequest->suggestions()->save($requestSuggestion);
    $segment = \App\Models\Segment::factory()->create();
    $supplierRequest->segments()->save($segment);
    $coverage = \App\Models\Coverage::factory()->create();
    $supplierRequest->coverages()->save($coverage);
    $activity = \App\Models\Activity::factory()->create();
    $supplierRequest->activities()->save($activity);

    // When the supplier request is deleted
    $supplierRequest->delete();

    // Then the supplier request and the relationship should be deleted
    $this->assertDatabaseMissing('supplier_requests', ['id' => $supplierRequest->id]);
    $this->assertDatabaseMissing('request_suggestions', ['supplier_request_id' => $requestSuggestion->id]);
    $this->assertDatabaseMissing('segment_supplier_request', ['supplier_request_id' => $requestSuggestion->id]);
    $this->assertDatabaseMissing('coverage_supplier_request', ['supplier_request_id' => $requestSuggestion->id]);
    $this->assertDatabaseMissing('activity_supplier_request', ['supplier_request_id' => $requestSuggestion->id]);
});
