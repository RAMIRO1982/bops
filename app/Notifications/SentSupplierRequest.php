<?php

namespace App\Notifications;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class SentSupplierRequest extends Notification
{
    use Queueable;

    public SupplierRequest $supplierRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(SupplierRequest $supplierRequest)
    {
        $this->supplierRequest = $supplierRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
//        return ['mail', 'database'];
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('Your supplier request has been sent.')
            ->with(new HtmlString('<b>Segment:</b> '.$this->supplierRequest->segment->name))
            ->with(new HtmlString('<b>Phone:</b> '.$this->supplierRequest->phone))
            ->with(new HtmlString('<b>Description:</b> '.$this->supplierRequest->description))
            ->line('Thank you for using Bops!');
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
            'required_product' => $this->supplierRequest->required_product,
            'request_type' => $this->supplierRequest->request_type,
        ];
    }
}
