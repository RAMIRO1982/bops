<?php

namespace App\Observers;

use App\Models\Position;

class PositionObserver
{
    public function created(Position $position): void
    {

    }

    public function updated(Position $position): void
    {
    }

    public function deleting(Position $position): void
    {
        $position->users()->each(fn ($user) => $user->update(['position_id' => null]));
    }

    public function deleted(Position $position): void
    {
    }
}
