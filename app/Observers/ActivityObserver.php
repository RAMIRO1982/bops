<?php

namespace App\Observers;

use App\Models\Activity;

class ActivityObserver
{
    public function created(Activity $activity): void
    {

    }

    public function updated(Activity $activity): void
    {
    }

    public function deleting(Activity $activity): void
    {
        $activity->companies()->detach();
        $activity->supplierRequests()->detach();
    }

    public function deleted(Activity $activity): void
    {
    }
}
