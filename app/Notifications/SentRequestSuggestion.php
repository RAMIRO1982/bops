<?php

namespace App\Notifications;

use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SentRequestSuggestion extends Notification implements ShouldQueue
{
    use Queueable;

    public RequestSuggestion $requestSuggestion;

    public function __construct(RequestSuggestion $requestSuggestion)
    {
        $this->requestSuggestion = $requestSuggestion;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(__('New response to your supplier request'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('A user has suggested a supplier for your request. To see it, you can follow the following link:'))
            ->action(__('View supplier suggestion'), SupplierRequest::getShortUrl(route('supplier-requests.index').'?request_numbers[0]='.$this->requestSuggestion->supplier_request_id.'&request_suggestion_id='.$this->requestSuggestion->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'request_suggestion_id' => $this->requestSuggestion->id,
            'supplier_request_id' => $this->requestSuggestion->supplier_request_id,
            'user' => $this->requestSuggestion->user->full_name,
            'company' => $this->requestSuggestion->user->company->name,
            'description' => $this->requestSuggestion->description,
        ];
    }
}
