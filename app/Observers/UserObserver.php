<?php

namespace App\Observers;

use App\Models\Rating;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {

    }

    public function updated(User $user): void
    {
    }

    public function deleting(User $user): void
    {
        $user->purchasingSegments()->detach();
        Rating::where('user_id', $user->id)->delete();
        $user->supplierRequests->each->delete();
        $user->requestSuggestions->each->delete();
        $user->ownerCompanies()->each(fn($company) => $company->update(['user_id' => null]));
    }

    public function deleted(User $user): void
    {
    }
}
