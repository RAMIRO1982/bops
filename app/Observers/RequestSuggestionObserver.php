<?php

namespace App\Observers;

use App\Events\SupplierRequestSuggestedEvent;
use App\Models\RequestSuggestion;
use App\Notifications\SentRequestSuggestion;
use Illuminate\Support\Facades\Notification;

class RequestSuggestionObserver
{
    public function created(RequestSuggestion $requestSuggestion): void
    {
        if($requestSuggestion->supplierRequest->state === 'active') {
            $notification = Notification::locale($requestSuggestion->supplierRequest->user->locale);
            $notification->send($requestSuggestion->supplierRequest->user, new SentRequestSuggestion($requestSuggestion));

            event(new SupplierRequestSuggestedEvent($requestSuggestion->supplierRequest->user_id));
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
