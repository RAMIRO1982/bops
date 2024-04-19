<?php

test('an employee can be deleted', function () {
    // Given an employee with search conditions
    $employee = \App\Models\Employee::factory()->create();
    $employee->searchConditions()->create([
        'condition' => '1=1',
    ]);

    // When the employee is deleted
    $employee->delete();

    // Then the employee and its search conditions should be deleted
    $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    $this->assertDatabaseMissing('search_conditions', ['conditionable_id' => $employee->id]);
});
