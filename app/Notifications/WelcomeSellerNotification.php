<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class WelcomeSellerNotification extends Notification implements ShouldQueue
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
            ->subject(__('🚀 Welcome to BOPS! Explore and connect with active sales opportunities'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('We are excited to have you with us.'))
            ->line(__('At BOPS we are building the platform that simplifies the way to connect B2B business opportunities, and now you are part of it.'))
            ->line(__('To help you get started, here\'s a look at what you can do in BOPS:'))
            ->line(new HtmlString('<ul><li>'.__('Explore active sales opportunities.').'</li><li>'.__('Receive notifications of sales opportunities that match your offer.').'</li><li>'.__('Connect with buyers interested in what you offer through internal messaging.').'</li></ul>'))
            ->line(__('We encourage you to complete your company profile to increase your visibility in buyers\' searches. A complete profile ensures that you stand out when buyers search for suppliers like you.'))
            ->action(__('Start exploring'), url(route('dashboard')));
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
