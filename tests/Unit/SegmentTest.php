<?php

test('a segment can be deleted', function () {

    // Given a segment with companies, keywords, users and supplier requests
    $segment = \App\Models\Segment::factory()->create();

    $company = \App\Models\Company::factory()->create();
    $keyword = \App\Models\Keyword::factory()->create();
    $user = \App\Models\User::factory()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $segment->companies()->attach($company);
    $segment->keywords()->attach($keyword);
    $segment->users()->attach($user);
    $segment->supplierRequests()->attach($supplierRequest);

    // When the segment is deleted
    $segment->delete();

    // Then the segment should be deleted along with its companies, keywords, users and supplier requests relations
    $this->assertDatabaseMissing('segments', [
        'id' => $segment->id,
    ]);

    $this->assertDatabaseMissing('company_segment', [
        'segment_id' => $segment->id,
    ]);

    $this->assertDatabaseMissing('keyword_segment', [
        'segment_id' => $segment->id,
    ]);

    $this->assertDatabaseMissing('segment_user', [
        'segment_id' => $segment->id,
    ]);

    $this->assertDatabaseMissing('segment_supplier_request', [
        'segment_id' => $segment->id,
    ]);
});
