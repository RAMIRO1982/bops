<?php

namespace App\Observers;

use App\Models\Segment;

class SegmentObserver
{
    public function created(Segment $segment): void
    {

    }

    public function updated(Segment $segment): void
    {
    }

    public function deleting(Segment $segment): void
    {
        $segment->keywords()->detach();
        $segment->companies()->detach();
        $segment->users()->detach();
        $segment->supplierRequests()->detach();
    }

    public function deleted(Segment $segment): void
    {
    }
}
