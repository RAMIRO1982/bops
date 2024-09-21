<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class SuggestSellersNotification extends Notification implements ShouldQueue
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
            ->subject(__('🤝 Strengthen the community: Recommend suppliers on BOPS'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('At BOPS, we are building the most valuable buyer community in Colombia, and your participation is key. Help strengthen the community by recommending trusted suppliers.'))
            ->line(__('Follow these steps:'))
            ->line(new HtmlString('<ol><li>'.__('Log in to BOPS.').'</li><li>'.__('Go to the "Recommendations" section.').'</li><li>'.__('Browse through the applications. You can filter them by your interest categories.').'</li><li>'.__('Enter the details of the supplier you recommend.').'</li><li>'.__('Post your recommendation. 🚀').'</li></ol>'))
            ->line(__('It\'s that easy!'))
            ->action(__('Start exploring'), url(route('dashboard')))
            ->line(__('Every recommendation strengthens our community and facilitates more effective connections between companies. We\'re counting on you!'));
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
