<?php

namespace App\Observers;

use App\Models\Employee;

class EmployeeObserver
{
    public function created(Employee $employee): void
    {

    }

    public function updated(Employee $employee): void
    {
    }

    public function deleting(Employee $employee): void
    {
        $employee->searchConditions()->each(fn ($condition) => $condition->delete());
    }

    public function deleted(Employee $employee): void
    {
    }
}
