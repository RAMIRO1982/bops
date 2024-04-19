<?php

test('a foundation can be deleted', function () {
    // Given we have a foundation with search conditions
    $foundation = \App\Models\Foundation::factory()->create();
    $foundation->searchConditions()->create([
        'condition' => '1=1',
    ]);

    // When we delete the foundation
    $foundation->delete();

    // Then the foundation and the search conditions should be deleted
    $this->assertDatabaseMissing('foundations', [
        'id' => $foundation->id,
    ]);

    $this->assertDatabaseMissing('search_conditions', [
        'conditionable_id' => $foundation->id,
    ]);
});
