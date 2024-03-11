<?php

namespace App\Observers;

use App\Models\Keyword;

class KeywordObserver
{
    public function created(Keyword $keyword): void
    {

    }

    public function updated(Keyword $keyword): void
    {
    }

    public function deleting(Keyword $keyword): void
    {
        $keyword->segments()->detach();
    }

    public function deleted(Keyword $keyword): void
    {
    }
}
