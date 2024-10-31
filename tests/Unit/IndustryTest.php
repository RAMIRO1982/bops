<?php

it('an industry can be deleted', function () {

    // Given an industry with segments
    $segment = \App\Models\Segment::factory()->create();

    // When the industry is deleted
    $segment->industry->delete();

    // Then the segment is also deleted
    $this->assertDatabaseMissing('segments', [
        'id' => $segment->id,
    ]);

});
