<?php

namespace App\Observers;

use App\Models\Industry;

class IndustryObserver
{
    public function created(Industry $industry): void
    {

    }

    public function updated(Industry $industry): void
    {
    }

    public function deleting(Industry $industry): void
    {
        $industry->segments()->each(function ($segment) {
            $segment->delete();
        });
    }

    public function deleted(Industry $industry): void
    {
    }
}
