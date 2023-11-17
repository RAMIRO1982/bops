<?php

namespace App\Observers;

use App\Models\City;
use App\Models\Continent;

class ContinentObserver
{
    /**
     * Handle the Continent "created" event.
     */
    public function created(Continent $continent): void
    {
        //
    }

    /**
     * Handle the Continent "updated" event.
     */
    public function updated(Continent $continent): void
    {
        //
    }

    public function deleting(Continent $continent): void
    {
        $continent->companies()->detach();
    }

    /**
     * Handle the Continent "deleted" event.
     */
    public function deleted(Continent $continent): void
    {
        //
    }

    /**
     * Handle the Continent "restored" event.
     */
    public function restored(Continent $continent): void
    {
        //
    }

    /**
     * Handle the Continent "force deleted" event.
     */
    public function forceDeleted(Continent $continent): void
    {
        //
    }
}
