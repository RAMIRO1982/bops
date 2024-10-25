<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\User;
use App\Notifications\WelcomeBuyerNotification;
use App\Notifications\WelcomeSellerNotification;

class UserObserver
{
    public function created(User $user): void
    {

    }

    public function updating(User $user): void
    {
        if ($user->isDirty('email_verified_at') && $user->getOriginal('email_verified_at') === null && $user->email_verified_at !== null) {
            if ($user->isBuyer()) {
                $user->notify(new WelcomeBuyerNotification());
            } elseif ($user->isSeller()) {
                $user->notify(new WelcomeSellerNotification());
            }
        }
    }

    public function updated(User $user): void
    {
    }

    public function deleting(User $user): void
    {
        $user->purchasingSegments()->detach();
        Review::where('user_id', $user->id)->delete();
        $user->supplierRequests->each->delete();
        $user->requestSuggestions->each->delete();
        $user->ownerCompanies()->each(fn($company) => $company->update(['user_id' => null]));
        $user->chats()->each(fn($chat) => $chat->delete());
        $user->publications->each->delete();
    }

    public function deleted(User $user): void
    {
    }
}
