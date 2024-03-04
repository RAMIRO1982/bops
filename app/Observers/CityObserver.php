<?php

namespace App\Observers;

use App\Models\City;
use App\Models\Coverage;

class CityObserver
{
    /**
     * Handle the City "created" event.
     */
    public function created(City $city): void
    {
        \App\Models\Coverage::create([
            'coverageable_id' => $city->id,
            'coverageable_type' => \App\Models\City::class,
        ]);
    }

    /**
     * Handle the City "updated" event.
     */
    public function updated(City $city): void
    {
        //
    }

    public function deleting(City $city): void
    {
        $city->companies()->detach();

        $coverage = Coverage::where('coverageable_id', $city->id)
            ->where('coverageable_type', City::class)
            ->first();

        $coverage->companies()->detach();
        $coverage->delete();
    }

    /**
     * Handle the City "deleted" event.
     */
    public function deleted(City $city): void
    {
        //
    }

    /**
     * Handle the City "restored" event.
     */
    public function restored(City $city): void
    {
        //
    }

    /**
     * Handle the City "force deleted" event.
     */
    public function forceDeleted(City $city): void
    {
        //
    }
}
