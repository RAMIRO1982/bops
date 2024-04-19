<?php

namespace App\Observers;

use App\Models\Department;

class DepartmentObserver
{
    public function created(Department $department): void
    {

    }

    public function updated(Department $department): void
    {
    }

    public function deleting(Department $department): void
    {
        $department->users()->each(function ($user) {
            $user->update(['department_id' => null]);
        });
    }

    public function deleted(Department $department): void
    {
    }
}
