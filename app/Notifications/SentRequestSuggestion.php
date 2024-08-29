<?php

namespace App\Notifications;

use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\HtmlString;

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
            ->subject(__('🎯 You have a new supplier recommendation!'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('A user has suggested a supplier for your request. To see it, you can follow the following link:'))
            ->action(__('View supplier suggestion'), SupplierRequest::getShortUrl(route('supplier-requests.index').'?request_numbers[0]='.$this->requestSuggestion->supplier_request_id.'&request_suggestion_id='.$this->requestSuggestion->id))
            ->line(new HtmlString('<p>'.__('If you do not wish to receive further emails or notifications for this supplier search, you can manage this in the section') . ' <a href="'.route('supplier-requests.index').'" style="color:#336699; text-decoration:underline;">' . __('Mis Solicitudes') . '</a> ' . __('or by clicking') . ' <a href="' . route('finalize-request',  [$this->requestSuggestion->supplier_request_id , $this->requestSuggestion->supplierRequest->user_id]) . '" target="_blank" style="color:#336699; text-decoration:underline;">' . __('here') . '</a>.</p>'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'request_suggestion_id' => $this->requestSuggestion->id,
            'supplier_request_id' => $this->requestSuggestion->supplier_request_id,
            'user' => $this->requestSuggestion->user->full_name,
            'company' => $this->requestSuggestion->user->company->name,
        ];
    }
}
