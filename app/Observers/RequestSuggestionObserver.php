<?php

namespace App\Observers;

use App\Events\SupplierRequestSuggestedEvent;
use App\Models\RequestSuggestion;
use App\Notifications\SentRequestSuggestion;
use App\Notifications\SuggestedNewSellerNotification;

class RequestSuggestionObserver
{
    public function created(RequestSuggestion $requestSuggestion): void
    {
        $user = $requestSuggestion->supplierRequest->user;
//        if (config('app.env') == 'production') {
            $user->notify((new SentRequestSuggestion($requestSuggestion))->locale($user->locale));

            event(new SupplierRequestSuggestedEvent($user->id));

            if (is_null($requestSuggestion->email)) {
                if ($requestSuggestion->company->user_id == null) {
                    $requestSuggestion->notify(new SuggestedNewSellerNotification($requestSuggestion));
                }
            }
//        }

        $requestSuggestion->supplierRequest->touch();
    }

    public function updated(RequestSuggestion $requestSuggestion): void {}

    public function deleting(RequestSuggestion $requestSuggestion): void {}

    public function deleted(RequestSuggestion $requestSuggestion): void {}
}
