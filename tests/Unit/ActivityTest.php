<?php

test('an activity can be deleted', function () {
    // Given we have an activity related to a company
    $activity = \App\Models\Activity::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $company->activities()->attach($activity);

    // When we delete the activity
    $activity->delete();

    // Then the activity should be deleted
    $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    $this->assertDatabaseMissing('activity_company', ['activity_id' => $activity->id]);
});
