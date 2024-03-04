<?php

namespace App\Observers;

use App\Models\City;
use App\Models\Continent;
use App\Models\Coverage;

class ContinentObserver
{
    /**
     * Handle the Continent "created" event.
     */
    public function created(Continent $continent): void
    {
        \App\Models\Coverage::create([
            'coverageable_id' => $continent->id,
            'coverageable_type' => \App\Models\Continent::class,
        ]);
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
        $coverage = Coverage::where('coverageable_id', $continent->id)
            ->where('coverageable_type', Continent::class)
            ->first();

        $coverage->companies()->detach();
        $coverage->delete();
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
