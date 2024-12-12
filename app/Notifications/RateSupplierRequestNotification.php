<?php

namespace App\Notifications;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class RateSupplierRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public SupplierRequest $supplierRequest;

    public function __construct(SupplierRequest $supplierRequest, $locale = 'en')
    {
        $this->supplierRequest = $supplierRequest->load('coverages');
        $this->locale = $locale;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $requiredProductWithCoverage = $this->supplierRequest->required_product . ' ';
        if($this->supplierRequest->coverages->count() > 0) {
            $requiredProductWithCoverage .= __('in') . ' ' . implode(', ', $this->supplierRequest->coverages->map(fn ($coverage) => $coverage->getCustomName())->toArray());
        }

        $shortRateURL = SupplierRequest::getShortUrl(route('supplier-requests.rate', $this->supplierRequest->id));

        return (new MailMessage)
            ->subject(__('Rate your request') . ': ' . \Str::limit($this->supplierRequest->required_product, 60, '...'))
            ->greeting(__('Hello').' '.$notifiable->name.'! 🙂')
            ->line(__('At BOPS, we want to know how your supplier request went ✨'))
            ->with(new HtmlString('<div><b>'.$requiredProductWithCoverage.'</b></div>'))
            ->with(new HtmlString('<div>' .__('Finished') . ' ' . $this->supplierRequest->closed_at->diffForHumans().'</div><br>'))
            ->line(__('Please rate the supplier you chose. Your opinion is very important and will help buyers make better choices.'))
            ->action(__('Rate now!') . ' 👍', $shortRateURL)
            ->line(new HtmlString('<p>'.__('If you\'d prefer not to receive notifications like this, you can manage your preferences by clicking').' <a href="'.route('stop-notification', ['rate-supplier-request', md5($notifiable->id.'bops')]).'" target="_blank" style="color:#336699; text-decoration:underline;">'.__('here').'</a>.</p>'));
    }
}
