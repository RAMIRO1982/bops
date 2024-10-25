<?php

use App\Models\SupplierRequest;

test('a supplier request can be deleted', function () {
    // Given a supplier request related to a request suggestion, segment, coverage, activity and user
    $supplierRequest = SupplierRequest::factory()->create();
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
    $this->assertDatabaseMissing('buyer_posts', ['postable_id' => $supplierRequest->id, 'postable_type' => SupplierRequest::class]);
});

test('when a supplier request is created, closed_at is created_at plus 15 days', function () {
    // Given a supplier request
    $supplierRequest = SupplierRequest::factory()->create();

    // Then the closed_at should be created_at plus 15 days
    $this->assertEquals($supplierRequest->created_at->addDays(15), $supplierRequest->closed_at);
});

// After creating the supplier request, should be a BuyerPostFactory created
// BuyerPost is a polymorphic relationship with SupplierRequest
// BuyerPost can be a SupplierRequest or a BuyerPublication
// BuyerPost has id postable_id and postable_type

test('when a supplier request is created, a buyer post is created', function () {
    // Given a supplier request
    $supplierRequest = SupplierRequest::factory()->create();

    // Then a buyer post should be created
    $this->assertDatabaseHas('buyer_posts', [
        'postable_id' => $supplierRequest->id,
        'postable_type' => SupplierRequest::class,
    ]);
});
