<?php

test('a position can be deleted', function () {
    // Given a position related to a user
    $position = \App\Models\Position::factory()->create();
    $user = \App\Models\User::factory()->create(['position_id' => $position->id]);

    // When the position is deleted
    $position->delete();

    // Then the user should not be related to the position
    $this->assertDatabaseMissing('users', ['position_id' => $position->id]);
    $this->assertDatabaseMissing('positions', ['id' => $position->id]);
});
