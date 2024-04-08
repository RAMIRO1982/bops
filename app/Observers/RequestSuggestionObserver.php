<?php

namespace App\Observers;

use App\Models\Company;
use App\Models\RequestSuggestion;

class RequestSuggestionObserver
{
    public function created(RequestSuggestion $requestSuggestion): void
    {
        Company::create([
            'name' => $requestSuggestion->company,
            'website' => $requestSuggestion->website,
        ]);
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
