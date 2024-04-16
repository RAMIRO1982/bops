<?php

namespace App\Notifications;

use App\Models\RequestSuggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SentRequestSuggestion extends Notification
{
    use Queueable;

    public RequestSuggestion $requestSuggestion;

    public function __construct(RequestSuggestion $requestSuggestion)
    {
        $this->requestSuggestion = $requestSuggestion;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'request_suggestion_id' => $this->requestSuggestion->id,
            'supplier_request_id' => $this->requestSuggestion->supplier_request_id,
            'user' => $this->requestSuggestion->user->name,
            'company' => $this->requestSuggestion->user->company->name,
            'description' => $this->requestSuggestion->description,
        ];
    }
}
