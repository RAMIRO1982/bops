<?php

namespace App\Observers;

use App\Models\Foundation;

class FoundationObserver
{
    public function created(Foundation $foundation): void
    {

    }

    public function updated(Foundation $foundation): void
    {
    }

    public function deleting(Foundation $foundation): void
    {
        $foundation->searchConditions()->each(function ($searchCondition) {
            $searchCondition->delete();
        });
    }

    public function deleted(Foundation $foundation): void
    {
    }
}
