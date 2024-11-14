<?php

namespace App\Notifications;

use App\Models\RequestSuggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SuggestedSellerRegistrationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public RequestSuggestion $requestSuggestion;

    public function __construct(RequestSuggestion $requestSuggestion)
    {
        $this->requestSuggestion = $requestSuggestion->load('company', 'supplierRequest.user.company', 'supplierRequest.segments');
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Opportunity to Connect with a Buyer'))
            ->greeting(__('dear_company_team', ['company' => $this->requestSuggestion->company->name]).',')
            ->line(__('I hope this message finds you well. My name is Ramiro and I am part of BOPS, a platform dedicated to helping companies find reliable suppliers and optimize purchasing management.'))
            ->line(
                __('supplier_email_presentation_supplier_request', [
                    'company' => $this->requestSuggestion->supplierRequest->user->company->name,
                    'segments' => $this->requestSuggestion->supplierRequest->segments->pluck('name')->implode(', '),
                ])
                .' '.__('Other users of our system have recommended your company as a potential supplier that could help them meet this need.')
            )
            ->line(__('supplier_email_invitation_register', ['company' => $this->requestSuggestion->supplierRequest->user->company->name]))
            ->line(__('To visit our website, click here:'))
            ->action(__('Go to BOPS'), route('home'))
            ->line(__('Thank you and we hope to see you soon on our platform!'));
    }
}
