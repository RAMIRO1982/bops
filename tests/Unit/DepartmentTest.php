<?php

test('a department can be deleted', function () {
    // Given a department related to a user
    $department = \App\Models\Department::factory()->create();
    $user = \App\Models\User::factory()->create(['department_id' => $department->id]);

    // When the department is deleted
    $department->delete();

    // Then the user should not be related to the department
    $this->assertDatabaseMissing('users', ['department_id' => $department->id]);
    $this->assertDatabaseMissing('departments', ['id' => $department->id]);
});
