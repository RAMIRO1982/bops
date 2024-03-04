<?php

namespace App\Observers;

use App\Models\Country;
use App\Models\Coverage;

class CountryObserver
{
    /**
     * Handle the Country "created" event.
     */
    public function created(Country $country): void
    {
        \App\Models\Coverage::create([
            'coverageable_id' => $country->id,
            'coverageable_type' => \App\Models\Country::class,
        ]);
    }

    /**
     * Handle the Country "updated" event.
     */
    public function updated(Country $country): void
    {
        //
    }

    public function deleting(Country $country): void
    {
        $coverage = Coverage::where('coverageable_id', $country->id)
            ->where('coverageable_type', Country::class)
            ->first();

        $coverage->companies()->detach();
        $coverage->delete();
    }

    /**
     * Handle the Country "deleted" event.
     */
    public function deleted(Country $country): void
    {
        //
    }

    /**
     * Handle the Country "restored" event.
     */
    public function restored(Country $country): void
    {
        //
    }

    /**
     * Handle the Country "force deleted" event.
     */
    public function forceDeleted(Country $country): void
    {
        //
    }
}
