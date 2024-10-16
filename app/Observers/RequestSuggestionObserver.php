<?php

namespace App\Observers;

use App\Events\SupplierRequestSuggestedEvent;
use App\Models\RequestSuggestion;
use App\Notifications\SentRequestSuggestion;

class RequestSuggestionObserver
{
    public function created(RequestSuggestion $requestSuggestion): void
    {
        if($requestSuggestion->supplierRequest->state === 'active') {
            $user = $requestSuggestion->supplierRequest->user;
            $user->notify((new SentRequestSuggestion($requestSuggestion))->locale($user->locale));

            event(new SupplierRequestSuggestedEvent($user->id));
        }

        $requestSuggestion->supplierRequest->touch();
    }

    public function updated(RequestSuggestion $requestSuggestion): void
    {
    }

    public function deleting(RequestSuggestion $requestSuggestion): void
    {
    }

    public function deleted(RequestSuggestion $requestSuggestion): void
    {
    }
}
