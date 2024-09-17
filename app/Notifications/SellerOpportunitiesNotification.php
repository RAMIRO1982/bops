<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class SellerOpportunitiesNotification extends Notification implements ShouldQueue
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
            ->subject(__('Explore and apply to active sales opportunities today at BOPS! 🔍'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('We want you to make the most of your BOPS profile. Today we invite you to explore active sales opportunities and connect with interested buyers.'))
            ->line(__('Follow these steps:'))
            ->line(new HtmlString('<ol><li>'.__('Log in to BOPS.').'</li><li>'.__('Filter opportunities by industry, segment, location and type of activity. For example, if you filter by the segment "Technology Accessories", you will find sales opportunities specific to suppliers in that area.').'</li><li>'.__('Click "Apply".').'</li><li>'.__('Enter your contact phone number, email, website and additional comments.').'</li><li>'.__('Publish your application. 🚀').'</li></ol>'))
            ->line(__('It\'s that easy!'))
            ->action(__('Go to BOPS'), url(route('dashboard')));
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
