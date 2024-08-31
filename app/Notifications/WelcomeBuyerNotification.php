<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class WelcomeBuyerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Welcome to the BOPS Buyer Community! Post, recommend and explore'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('We are excited to have you at BOPS. Together, we will build the most valuable buyer community in Colombia.'))
            ->line(__('To get started, here\'s a look at the key features you can explore:'))
            ->line(new HtmlString('<div style="font-size: 16px"><ul><li><b>'.__('Search').':</b> '.__('Explore recommended suppliers.').'</li><li><b>'.__('Requests').':</b> '.__('Post supplier searches and receive recommendations.').'</li><li><b>'.__('Recommendations').':</b> '.__('Help other buyers by sharing your experiences.').'</li><li><b>'.__('Messaging').':</b> '.__('Connect with other buyers and suppliers through internal messaging.').'</li></ul></div>'))
            ->line(__('Your participation is key to strengthening the community, so we encourage you to:'))
            ->line(new HtmlString('<div style="font-size: 16px"><ul><li>'.__('Share your supplier recommendations with buyers who are actively searching.').'</li><li>'.__('Posting your first supplier request').'</li></ul></div>'))
            ->action(strtoupper(__('Start exploring')), url(route('dashboard')));
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
