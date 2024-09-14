<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class CompleteProfileSellerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct($locale = 'en')
    {
        $this->locale = $locale;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('📈 Increase your visibility on BOPS: Complete your supplier profile'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('We are pleased to inform you that your supplier profile is now active in the BOPS directory, where buyers can find you. To increase your visibility and stand out in searches, we invite you to complete your company information.'))
            ->line(__('Completing your profile is easy:'))
            ->line(new HtmlString('<ol><li>'.__('Log in to BOPS.').'</li><li>'.__('Go to the "Profile" section at the top right.').'</li><li>'.__('Update your company data to improve your positioning.').'</li></ol>'))
            ->action(__('Start exploring'), url(route('dashboard')))
            ->line(__('Thank you for being part of BOPS!'));

    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
