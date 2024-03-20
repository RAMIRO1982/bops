<?php

namespace Tests\Unit;

use App\Models\Segment;
use App\Models\User;

it('When a user is deleted also should be deleted the purchasing segments', function () {

    // Given a user with a purchasing segment
    $user = User::factory()->create();
    $segment = Segment::factory()->create();
    $user->purchasingSegments()->attach($segment->id);

    $this->assertDatabaseHas('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $segment->id
    ]);

    // When the user is deleted
    $user->delete();

    // Then the segment should not be attached to the user
    $this->assertDatabaseMissing('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $segment->id
    ]);
});
