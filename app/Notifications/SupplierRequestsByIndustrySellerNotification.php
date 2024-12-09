<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class SupplierRequestsByIndustrySellerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Collection $supplierRequests;

    public function __construct(Collection $supplierRequests, $locale = 'en')
    {
        $this->supplierRequests = $supplierRequests;
        $this->locale = $locale;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $greetings = isset($notifiable->name) ? __('Hello').' '.$notifiable->name.'!' : __('Hello').'!';
        $callToActionLink = isset($notifiable->name) ? route('dashboard') : route('home');

        $mailMessage = (new MailMessage)
            ->subject(__('🌟 New Sales Opportunities in Your Industry!'))
            ->greeting($greetings)
            ->line(__('We have found several new supplier requests in your industry that might interest you. Take a look and don\'t miss out on these opportunities! 📈'))
            ->line('')
            ->line('')
            ->line('');

        foreach ($this->supplierRequests as $request) {
            $productLine = new HtmlString('🔹 <b style="color: #336699; font-size: 18px">'.$request->required_product.'</b><br>'.$request->user->company->name.' | '.implode(', ', $request->coverages->map(fn ($coverage) => $coverage->coverageable->name)->toArray()));

            $mailMessage->line($productLine)
                ->line('')
                ->line('');
        }

        $mailMessage->action(new HtmlString('<b style="font-size: 16px">'.__('Go to BOPS').'</b>'), $callToActionLink)
            ->line(new HtmlString('<p>'.__('If you no longer wish to receive notifications of this type, you can manage it by clicking').' <a href="'.route('stop-notification', ['supplier-requests-by-industry-seller-notification', md5($notifiable->id.'bops')]).'" target="_blank" style="color:#336699; text-decoration:underline;">'.__('here').'</a>.</p>'));

        return $mailMessage;
    }
}
