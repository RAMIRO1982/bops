<?php

namespace App\Observers;

use App\Models\Company;
use App\Models\RequestSuggestion;
use Illuminate\Support\Facades\Notification;

class RequestSuggestionObserver
{
    public function created(RequestSuggestion $requestSuggestion): void
    {
        Company::create([
            'name' => $requestSuggestion->company,
            'website' => $requestSuggestion->website,
        ]);

        $notification = Notification::locale(config('app.lang.default'));
        $notification->send($requestSuggestion->supplierRequest->user, new \App\Notifications\SentRequestSuggestion($requestSuggestion));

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
