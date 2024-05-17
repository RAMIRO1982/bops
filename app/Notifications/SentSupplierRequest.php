<?php

namespace App\Notifications;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Illuminate\Contracts\Queue\ShouldQueue;

class SentSupplierRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public SupplierRequest $supplierRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(SupplierRequest $supplierRequest)
    {
        $this->supplierRequest = $supplierRequest->load('user', 'coverages', 'segments', 'activities');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mailMessage = (new MailMessage())
            ->subject(__('New Supplier Request'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('A buyer has published a supplier request and you may be interested in it.'))
            ->with(new HtmlString("<b>".__('Required products or services').":</b> ".$this->supplierRequest->required_product));

        if(!empty($this->supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])) {
            $mailMessage->with(new HtmlString("<b>".__('Request Type').":</b> ".__(SupplierRequest::REQUEST_TYPE[$this->supplierRequest->request_type])));
        }

        return $mailMessage
            ->with(new HtmlString("<b>".__('Description').":</b> ".$this->supplierRequest->description))
            ->action(__('View supplier request'), SupplierRequest::getShortUrl(route('buyer-communities.index').'?request_numbers[0]='.$this->supplierRequest->id));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'supplier_request_id' => $this->supplierRequest->id,
            'user' => $this->supplierRequest->user->name,
            'company' => $this->supplierRequest->user->company->name,
            'description' => $this->supplierRequest->required_product
        ];
    }
}
