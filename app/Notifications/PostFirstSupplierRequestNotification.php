<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class PostFirstSupplierRequestNotification extends Notification implements ShouldQueue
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
            ->subject(__('Post your first supplier request on BOPS! 🚀'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('Today we want to help you publish your first supplier request in BOPS. It\'s quick and easy:'))
            ->line(new HtmlString('<ol><li>'.__('Log in to BOPS.').'</li><li>'.__('Go to the "Requests" section and click on "Request".➕').'</li><li>'.__('Fill in the details: products or services, location, supplier segment, request type, and description.').'</li><li>'.__('Indicate whether you want to share the search with buyers and/or suppliers.').'</li><li>'.__('Post your request.').'</li></ol>'))
            ->line(__('Done! 🚀'))
            ->line(__('It\'s that simple to start receiving recommendations from the community.'))
            ->action(__('Start exploring'), url(route('dashboard')));
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
