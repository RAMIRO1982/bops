<?php

test('a keyword can be deleted', function () {
    // Given a keyword related to a segment
    $keyword = \App\Models\Keyword::factory()->create();
    $segment = \App\Models\Segment::factory()->create();
    $keyword->segments()->attach($segment);

    // When the keyword is deleted
    $keyword->delete();

    // Then the keyword and the relationship should be removed
    $this->assertDatabaseMissing('keywords', ['id' => $keyword->id]);
    $this->assertDatabaseMissing('keyword_segment', ['keyword_id' => $keyword->id]);
});
