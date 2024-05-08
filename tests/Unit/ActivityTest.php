<?php

test('an activity can be deleted', function () {
    // Given we have an activity related to a company and a supplier request
    $activity = \App\Models\Activity::factory()->create();
    $activity->companies()->attach(\App\Models\Company::factory()->create());
    $activity->supplierRequests()->attach(\App\Models\SupplierRequest::factory()->create());

    // When we delete the activity
    $activity->delete();

    // Then the activity should be deleted
    $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    $this->assertDatabaseMissing('activity_company', ['activity_id' => $activity->id]);
    $this->assertDatabaseMissing('activity_supplier_request', ['activity_id' => $activity->id]);
});
